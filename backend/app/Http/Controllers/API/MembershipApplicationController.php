<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\MembershipFee;
use App\Models\MembershipPayment;
use App\Models\TrainingCenter;
use App\Models\TrainingCenterOffer;
use App\Models\User;
use App\Services\PayMongo\PayMongoService;
use App\Support\CombatWeightDivision;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MembershipApplicationController extends Controller
{
    public function index(Request $request)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $applications = MembershipApplication::with(['member', 'offer', 'membershipFee', 'payment'])
            ->where('training_center_id', $trainingCenterId)
            ->orderByDesc('created_at')
            ->get();

        $applications->each(function (MembershipApplication $application) {
            $this->reconcileFinanceAcceptedApproval($application);
        });

        return response()->json($applications, 200);
    }

    public function memberIndex(Request $request)
    {
        $applications = MembershipApplication::with(['trainingCenter', 'offer', 'membershipFee', 'payment'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        $applications->each(function (MembershipApplication $application) {
            $this->reconcileFinanceAcceptedApproval($application);
            $this->decorateMembershipLifecycle($application);
        });

        return response()->json($applications, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'training_center_id' => 'required|exists:training_centers,id',
            'offer_id' => 'nullable|exists:training_center_offers,id',
            'membership_fee_id' => 'required|exists:membership_fees,id',
            'home_address' => 'required|string|max:255',
            'weight_kg' => 'required|numeric|min:30|max:250',
            'combat_sport' => 'nullable|string|max:50',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_number' => ['required', 'string', 'regex:/^\+639\d{9}$/'],
            'questionnaire' => 'nullable',
            'waivers' => 'required',
            'signature_name' => 'required|string|max:255',
            'signed_at' => 'required|date',
            'medical_clearance' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $member = $request->user();

        $trainingCenter = TrainingCenter::where('id', $request->training_center_id)
            ->where('status', 'approved')
            ->whereHas('membershipFees', function ($query) {
                $query->where('is_active', true)
                    ->whereNotNull('price')
                    ->where('price', '>', 0);
            })
            ->first();

        if (!$trainingCenter) {
            return response()->json(['message' => 'Training center is not available.'], 404);
        }

        $existingPending = MembershipApplication::where('user_id', $member->id)
            ->where('training_center_id', $trainingCenter->id)
            ->whereIn('status', ['pending_payment', 'pending_approval'])
            ->first();

        if ($existingPending) {
            return response()->json([
                'message' => 'You already have an active application for this training center.',
                'application' => $existingPending,
            ], 409);
        }

        /** @var MembershipApplication|null $latestApproved */
        $latestApproved = MembershipApplication::query()
            ->with('membershipFee')
            ->where('user_id', $member->id)
            ->where('training_center_id', $trainingCenter->id)
            ->where('status', 'approved')
            ->orderByDesc('approved_at')
            ->first();

        if ($latestApproved instanceof MembershipApplication && $latestApproved->membershipIsActive()) {
            $this->decorateMembershipLifecycle($latestApproved);
            return response()->json([
                'message' => 'You already have an active approved membership for this training center.',
                'application' => $latestApproved,
            ], 409);
        }

        $offerId = $request->offer_id;
        if ($offerId) {
            $offer = TrainingCenterOffer::where('training_center_id', $trainingCenter->id)
                ->where('id', $offerId)
                ->where('is_active', true)
                ->first();
            if (!$offer) {
                return response()->json(['message' => 'Selected offer is not available.'], 422);
            }
        }

        $membershipFee = MembershipFee::where('training_center_id', $trainingCenter->id)
            ->where('id', $request->membership_fee_id)
            ->where('is_active', true)
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->first();

        if (!$membershipFee) {
            return response()->json(['message' => 'Selected membership fee is not available.'], 422);
        }

        $questionnaire = $this->normalizeArrayInput($request->input('questionnaire', []));
        $waivers = $this->normalizeArrayInput($request->input('waivers', []));

        if (empty($waivers['assumption_of_risk']) || empty($waivers['liability_waiver']) || empty($waivers['emergency_consent'])) {
            return response()->json([
                'message' => 'Required waivers must be accepted before submitting.',
            ], 422);
        }

        $riskScore = $this->calculateRiskScore($questionnaire);
        $riskLevel = $this->resolveRiskLevel($riskScore);

        $weightKg = round((float) $request->input('weight_kg'), 2);
        $detectedSport = CombatWeightDivision::normalizeSport(
            (string) ($request->input('combat_sport') ?: CombatWeightDivision::inferSportFromTrainingCenter($trainingCenter))
        );
        $weightDivision = CombatWeightDivision::resolve($weightKg, $detectedSport);

        $medicalPath = null;
        if ($request->hasFile('medical_clearance')) {
            $medicalPath = $request->file('medical_clearance')->store('member-medical', 'public');
        }

        $application = DB::transaction(function () use ($member, $trainingCenter, $offerId, $membershipFee, $riskScore, $riskLevel, $request, $medicalPath, $questionnaire, $waivers, $weightKg, $weightDivision) {
            $application = MembershipApplication::create([
                'user_id' => $member->id,
                'training_center_id' => $trainingCenter->id,
                'offer_id' => $offerId,
                'membership_fee_id' => $membershipFee->id,
                'status' => 'pending_payment',
                'submitted_at' => Carbon::now(),
                'risk_score' => $riskScore,
                'risk_level' => $riskLevel,
                'home_address' => $request->home_address,
                'weight_kg' => $weightKg,
                'combat_sport' => $weightDivision['sport'],
                'weight_division_name' => $weightDivision['division_name'],
                'weight_division_code' => $weightDivision['division_code'],
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_number' => $request->emergency_contact_number,
                'emergency_contact_relationship' => trim(($request->emergency_contact_name ?? '') . ' | ' . ($request->emergency_contact_number ?? '')),
                'medical_clearance_path' => $medicalPath,
                'questionnaire' => $questionnaire,
                'waivers' => $waivers,
                'signature_name' => $request->signature_name,
                'signed_at' => $request->signed_at,
            ]);

            MembershipPayment::create([
                'membership_application_id' => $application->id,
                'amount' => $membershipFee->price,
                'proof_path' => null,
                'status' => 'pending',
                'channel' => 'cash',
            ]);

            return $application->fresh(['membershipFee', 'trainingCenter', 'payment']);
        });

        return response()->json($application, 201);
    }

    public function submitPayment(Request $request, $id)
    {
        $request->validate([
            'channel' => 'required|in:cash,online',
        ]);

        $member = $request->user();
        $application = MembershipApplication::where('id', $id)
            ->where('user_id', $member->id)
            ->with('payment')
            ->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found.'], 404);
        }

        if (!$application->payment) {
            return response()->json(['message' => 'Payment record not found.'], 404);
        }

        if ($application->status !== 'pending_payment') {
            return response()->json(['message' => 'Only pending payment applications can submit payment.'], 409);
        }

        $channel = (string) $request->input('channel');

        if ($channel === 'online') {
            return response()->json([
                'message' => 'Use PayMongo checkout to submit online payments.',
            ], 422);
        }

        if (
            $application->payment->paymongo_checkout_id
            && strtolower((string) $application->payment->channel) === 'online'
            && strtolower((string) $application->payment->status) === 'pending'
        ) {
            return response()->json([
                'message' => 'An online checkout is already in progress. Complete it first before switching to cash.',
            ], 409);
        }

        $application->payment()->update([
            'channel' => $channel,
            'status' => 'awaiting_frontdesk_payment',
            'payment_date' => now(),
        ]);

        return response()->json([
            'message' => 'Payment submitted successfully.',
            'application' => $application->fresh(['membershipFee', 'trainingCenter', 'payment']),
        ]);
    }

    public function cancelPendingPayment(Request $request, $id)
    {
        $member = $request->user();
        $application = MembershipApplication::where('id', $id)
            ->where('user_id', $member->id)
            ->with('payment')
            ->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found.'], 404);
        }

        if ($application->status !== 'pending_payment') {
            return response()->json(['message' => 'Only pending payment applications can be cancelled.'], 409);
        }

        $canCancelPendingPayment = !$application->payment
            || (
                in_array($application->payment->status, ['pending', 'awaiting_frontdesk_payment'], true)
                && !$application->payment->proof_path
                && !$application->payment->member_proof_path
                && !$application->payment->frontdesk_received_at
                && !$application->payment->finance_received_at
            );

        if (!$canCancelPendingPayment) {
            return response()->json(['message' => 'This application already has a submitted payment and cannot be cancelled.'], 409);
        }

        DB::transaction(function () use ($application) {
            if ($application->medical_clearance_path) {
                Storage::disk('public')->delete($application->medical_clearance_path);
            }

            if ($application->payment) {
                $application->payment->delete();
            }

            $application->delete();
        });

        return response()->json([
            'message' => 'Pending application cancelled.',
        ], 200);
    }

    public function createPayMongoCheckout(Request $request, $id)
    {
        $request->validate([
            'success_url' => 'required|url',
            'cancel_url' => 'required|url',
        ]);

        $member = $request->user();
        $application = MembershipApplication::where('id', $id)
            ->where('user_id', $member->id)
            ->with(['trainingCenter', 'membershipFee', 'payment'])
            ->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found.'], 404);
        }

        if (!$application->payment) {
            return response()->json(['message' => 'Payment record not found.'], 404);
        }

        if ($application->status !== 'pending_payment') {
            return response()->json(['message' => 'Only pending payment applications can submit payment.'], 409);
        }

        if (
            $application->payment->paymongo_checkout_id
            && strtolower((string) $application->payment->status) === 'pending'
            && strtolower((string) $application->payment->channel) === 'online'
        ) {
            return response()->json(['message' => 'Online checkout is already in progress.'], 409);
        }

        if (strtolower((string) $application->payment->status) !== 'pending') {
            return response()->json(['message' => 'Payment has already been submitted.'], 409);
        }

        try {
            $paymongoService = new PayMongoService();

            $checkoutData = [
                'line_items' => [
                    [
                        'currency' => 'PHP',
                        'amount' => (int) ($application->payment->amount * 100), // Convert to centavos
                        'description' => "{$application->membershipFee->membership_type} - {$application->trainingCenter->center_name}",
                        'quantity' => 1,
                        'name' => $application->membershipFee->membership_type,
                    ],
                ],
                'payment_method_types' => ['gcash', 'card', 'paymaya'],
                'success_url' => $request->input('success_url'),
                'cancel_url' => $request->input('cancel_url'),
                'description' => "Membership payment for {$application->trainingCenter->center_name}",
                'metadata' => [
                    'application_id' => $application->id,
                    'member_id' => $member->id,
                    'training_center_id' => $application->training_center_id,
                    'member_email' => $member->email,
                    'member_name' => $member->name,
                ],
            ];

            $checkoutResponse = $paymongoService->createCheckout($checkoutData);
            $checkoutId = $checkoutResponse['data']['id'];
            $checkoutUrl = $checkoutResponse['data']['attributes']['checkout_url'];

            // Store PayMongo reference in payment record
            $application->payment()->update([
                'paymongo_checkout_id' => $checkoutId,
                'channel' => 'online',
            ]);

            return response()->json([
                'message' => 'PayMongo checkout created successfully.',
                'data' => [
                    'checkout_id' => $checkoutId,
                    'checkout_url' => $checkoutUrl,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create PayMongo checkout.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function confirmPayMongoPayment(Request $request, $id)
    {
        $member = $request->user();
        $application = MembershipApplication::where('id', $id)
            ->where('user_id', $member->id)
            ->with(['membershipFee', 'trainingCenter', 'payment'])
            ->first();

        if (!$application || !$application->payment) {
            return response()->json(['message' => 'Application not found.'], 404);
        }

        $payment = $application->payment;

        // Already confirmed — just return current state
        if (in_array($payment->status, ['remitted_to_finance', 'received_by_finance', 'approved'], true)) {
            return response()->json([
                'message' => 'Payment already confirmed.',
                'application' => $application->fresh(['membershipFee', 'trainingCenter', 'payment']),
            ]);
        }

        if (!$payment->paymongo_checkout_id) {
            return response()->json(['message' => 'No PayMongo checkout found for this payment.'], 409);
        }

        try {
            $paymongoService = new PayMongoService();
            $checkout = $paymongoService->retrieveCheckout($payment->paymongo_checkout_id);

            $paymentStatus = data_get($checkout, 'data.attributes.payment_intent.attributes.status')
                ?? data_get($checkout, 'data.attributes.status');

            $payments = data_get($checkout, 'data.attributes.payments', []);
            $referenceNumber = data_get($payments, '0.id')
                ?? data_get($checkout, 'data.attributes.payment_intent.id')
                ?? $payment->paymongo_checkout_id;

            // Accept both 'paid' checkout status and 'succeeded' payment_intent status
            if ($paymentStatus === 'paid' || $paymentStatus === 'succeeded') {
                $payment->update([
                    'status' => 'remitted_to_finance',
                    'channel' => 'online',
                    'payment_date' => now(),
                    'paymongo_payment_reference' => $referenceNumber,
                    'remittance_reference' => $referenceNumber,
                    'proof_path' => null,
                    'member_proof_path' => null,
                ]);

                if ($application->status === 'pending_payment') {
                    $application->update([
                        'status' => 'pending_approval',
                    ]);
                }

                return response()->json([
                    'message' => 'Payment confirmed successfully.',
                    'application' => $application->fresh(['membershipFee', 'trainingCenter', 'payment']),
                ]);
            }

            return response()->json([
                'message' => 'Payment not yet completed on PayMongo.',
                'paymongo_status' => $paymentStatus,
            ], 202);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to verify payment with PayMongo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function registeredMembers(Request $request)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $registrations = MembershipApplication::with(['member', 'membershipFee'])
            ->where('training_center_id', $trainingCenterId)
            ->where('status', 'approved')
            ->orderByDesc('approved_at')
            ->get();

        return response()->json($registrations, 200);
    }

    public function frontdeskApprove(Request $request, $id)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $application = MembershipApplication::with('payment')
            ->where('training_center_id', $trainingCenterId)
            ->where('id', $id)
            ->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found.'], 404);
        }

        if ($application->status === 'approved') {
            return response()->json(['message' => 'Application already approved.'], 409);
        }

        if ($application->status !== 'pending_approval') {
            return response()->json(['message' => 'Only pending approval applications can be approved by frontdesk.'], 409);
        }

        $application->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => Carbon::now(),
            'rejection_reason' => null,
        ]);

        return response()->json([
            'message' => 'Membership approved successfully.',
            'application' => $application->fresh(['payment']),
        ], 200);
    }

    public function frontdeskReject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ]);

        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $application = MembershipApplication::with('payment')
            ->where('training_center_id', $trainingCenterId)
            ->where('id', $id)
            ->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found.'], 404);
        }

        if ($application->status !== 'pending_approval') {
            return response()->json(['message' => 'Only pending approval applications can be rejected by frontdesk.'], 409);
        }

        $application->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => $request->user()->id,
            'approved_at' => Carbon::now(),
        ]);

        if ($application->payment && $application->payment->status === 'received_by_finance') {
            $application->payment->update([
                'status' => 'rejected',
                'rejection_reason' => 'Application rejected by frontdesk: ' . $request->rejection_reason,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => Carbon::now(),
            ]);
        }

        return response()->json([
            'message' => 'Membership rejected.',
            'application' => $application,
        ], 200);
    }

    private function calculateRiskScore(array $questionnaire): int
    {
        $sections = ['medical_history', 'physical_limitations', 'combat_risk'];
        $score = 0;

        foreach ($sections as $section) {
            if (!isset($questionnaire[$section]) || !is_array($questionnaire[$section])) {
                continue;
            }

            foreach ($questionnaire[$section] as $value) {
                if ($this->isYes($value)) {
                    $score++;
                }
            }
        }

        if (isset($questionnaire['physician_clearance']['restricted']) && $this->isYes($questionnaire['physician_clearance']['restricted'])) {
            $score += 2;
        }

        return $score;
    }

    private function resolveRiskLevel(int $score): string
    {
        if ($score >= 6) {
            return 'high';
        }

        if ($score >= 3) {
            return 'moderate';
        }

        return 'low';
    }

    private function isYes($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            return in_array(strtolower($value), ['yes', 'true', '1'], true);
        }

        return false;
    }

    private function normalizeArrayInput($input): array
    {
        if (is_array($input)) {
            return $input;
        }

        if (is_string($input)) {
            $decoded = json_decode($input, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    private function decorateMembershipLifecycle(MembershipApplication $application): void
    {
        $expiresAt = $application->membershipExpiresAt();
        $daysLeft = $application->membershipDaysLeft();
        $isExpired = $application->membershipIsExpired();

        $effectiveStatus = $application->status;
        $lifecycleStatus = null;
        $suggestions = [];

        if ($application->status === 'approved' && $expiresAt) {
            if ($isExpired) {
                $effectiveStatus = 'expired';
                $lifecycleStatus = 'expired';
                $suggestions = [
                    'Your membership has expired. Submit a renewal application to restore session access.',
                    'Open the center details and choose a new membership plan before booking new sessions.',
                ];
            } elseif ($daysLeft !== null && $daysLeft <= 3) {
                $lifecycleStatus = 'expiring_critical';
                $suggestions = [
                    'Renew immediately to avoid interruptions in your class bookings.',
                    'Prepare payment proof now so frontdesk can process your renewal quickly.',
                ];
            } elseif ($daysLeft !== null && $daysLeft <= 7) {
                $lifecycleStatus = 'expiring_soon';
                $suggestions = [
                    'Renew within this week to keep your membership continuously active.',
                ];
            } elseif ($daysLeft !== null && $daysLeft <= 14) {
                $lifecycleStatus = 'expiring_warning';
                $suggestions = [
                    'Your membership is nearing expiry. Review renewal plans and schedule payment early.',
                ];
            } else {
                $lifecycleStatus = 'active';
                $suggestions = [
                    'Your membership is active. Keep track of your expiry date while planning sessions.',
                ];
            }
        }

        $application->setAttribute('membership_duration_months', (int) ($application->membershipFee?->duration_months ?? 0));
        $application->setAttribute('membership_expires_at', $expiresAt?->toISOString());
        $application->setAttribute('membership_days_left', $daysLeft);
        $application->setAttribute('membership_is_expired', $isExpired);
        $application->setAttribute('membership_lifecycle_status', $lifecycleStatus);
        $application->setAttribute('membership_effective_status', $effectiveStatus);
        $application->setAttribute('membership_dss_suggestions', $suggestions);
    }

    private function reconcileFinanceAcceptedApproval(MembershipApplication $application): void
    {
        $paymentStatus = strtolower((string) ($application->payment?->status ?? ''));
        $applicationStatus = strtolower((string) ($application->status ?? ''));

        if ($paymentStatus !== 'received_by_finance' || $applicationStatus === 'approved') {
            return;
        }

        $approvedBy = $application->payment?->finance_received_by
            ?? $application->payment?->reviewed_by
            ?? $application->approved_by;

        $approvedAt = $application->payment?->finance_received_at
            ?? $application->payment?->reviewed_at
            ?? Carbon::now();

        $application->update([
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => $approvedAt,
            'rejection_reason' => null,
        ]);

        $application->refresh();
        $application->loadMissing(['trainingCenter', 'offer', 'membershipFee', 'payment']);
    }

    private function resolveTrainingCenterId(User $user): ?int
    {
        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }

        return $user->training_center_id;
    }
}
