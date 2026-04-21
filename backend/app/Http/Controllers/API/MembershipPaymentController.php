<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipPayment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MembershipPaymentController extends Controller
{
    public function index(Request $request)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $payments = MembershipPayment::with(['application.member', 'application.offer', 'application.membershipFee', 'application.trainingCenter'])
            ->whereHas('application', function ($query) use ($trainingCenterId) {
                $query->where('training_center_id', $trainingCenterId);
            })
            ->orderByDesc('created_at')
            ->get();

        return response()->json($payments, 200);
    }

    public function receiveByFrontdesk(Request $request, $id)
    {
        $request->validate([
            'channel' => 'nullable|string|in:cash,bank_transfer,gcash,online_gateway,other',
            'remittance_notes' => 'nullable|string|max:1000',
        ]);

        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $payment = MembershipPayment::with('application')
            ->where('id', $id)
            ->whereHas('application', function ($query) use ($trainingCenterId) {
                $query->where('training_center_id', $trainingCenterId);
            })
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        if (!in_array($payment->status, ['awaiting_frontdesk_payment', 'rejected'], true)) {
            return response()->json(['message' => 'Payment cannot be received in its current state.'], 409);
        }

        if (($payment->channel ?: 'cash') !== 'cash' && $request->input('channel', $payment->channel) !== 'cash') {
            return response()->json(['message' => 'Frontdesk receiving is only required for cash payments.'], 409);
        }

        $receiptNumber = $payment->receipt_number ?: $this->generateReceiptNumber();

        $payment->update([
            'proof_path' => null,
            'status' => 'received_by_frontdesk',
            'channel' => 'cash',
            'payment_date' => Carbon::now()->toDateString(),
            'receipt_number' => $receiptNumber,
            'frontdesk_received_by' => $request->user()->id,
            'frontdesk_received_at' => Carbon::now(),
            'remittance_notes' => $request->input('remittance_notes'),
            'rejection_reason' => null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => Carbon::now(),
        ]);

        if ($payment->application && $payment->application->status !== 'approved') {
            $payment->application->update([
                'status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => Carbon::now(),
                'rejection_reason' => null,
            ]);
        }

        return response()->json([
            'message' => 'Cash payment received and membership approved.',
            'payment' => $payment->fresh(['application']),
        ], 200);
    }

    public function remitToFinance(Request $request, $id)
    {
        $request->validate([
            'remittance_reference' => 'nullable|string|max:255',
            'remittance_notes' => 'nullable|string|max:1000',
        ]);

        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $payment = MembershipPayment::with('application')
            ->where('id', $id)
            ->whereHas('application', function ($query) use ($trainingCenterId) {
                $query->where('training_center_id', $trainingCenterId);
            })
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        if (($payment->channel ?: 'cash') !== 'cash') {
            return response()->json(['message' => 'Only cash payments are remitted by frontdesk.'], 409);
        }

        if ($payment->status !== 'received_by_frontdesk') {
            return response()->json(['message' => 'Only frontdesk-received payments can be remitted.'], 409);
        }

        $payment->update([
            'status' => 'remitted_to_finance',
            'frontdesk_remitted_by' => $request->user()->id,
            'frontdesk_remitted_at' => Carbon::now(),
            'remittance_reference' => $request->input('remittance_reference'),
            'remittance_notes' => $request->input('remittance_notes', $payment->remittance_notes),
            'rejection_reason' => null,
        ]);

        if ($payment->application && $payment->application->status === 'pending_payment') {
            $payment->application->update([
                'status' => 'pending_approval',
                'rejection_reason' => null,
            ]);
        }

        return response()->json([
            'message' => 'Payment remitted to finance.',
            'payment' => $payment->fresh(['application']),
        ], 200);
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'finance_notes' => 'nullable|string|max:1000',
        ]);

        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $payment = MembershipPayment::with('application')
            ->where('id', $id)
            ->whereHas('application', function ($query) use ($trainingCenterId) {
                $query->where('training_center_id', $trainingCenterId);
            })
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        if ($payment->status === 'received_by_finance') {
            if ($payment->application && $payment->application->status !== 'approved') {
                $payment->application->update([
                    'status' => 'approved',
                    'approved_by' => $request->user()->id,
                    'approved_at' => Carbon::now(),
                    'rejection_reason' => null,
                ]);
            }

            return response()->json([
                'message' => 'Payment already accepted by finance and membership is approved.',
                'payment' => $payment->fresh(['application']),
            ], 200);
        }

        if (!in_array($payment->status, ['remitted_to_finance', 'awaiting_frontdesk_payment'], true)) {
            return response()->json(['message' => 'Only remitted payments can be received by finance.'], 409);
        }

        $payment->update([
            'status' => 'received_by_finance',
            'rejection_reason' => null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => Carbon::now(),
            'finance_received_by' => $request->user()->id,
            'finance_received_at' => Carbon::now(),
            'finance_notes' => $request->input('finance_notes'),
        ]);

        if ($payment->application) {
            $payment->application->update([
                'status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => Carbon::now(),
                'rejection_reason' => null,
            ]);
        }

        return response()->json([
            'message' => 'Payment approved by finance and membership activated.',
            'payment' => $payment->fresh(['application']),
        ], 200);
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $payment = MembershipPayment::with('application')
            ->where('id', $id)
            ->whereHas('application', function ($query) use ($trainingCenterId) {
                $query->where('training_center_id', $trainingCenterId);
            })
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        if (!in_array($payment->status, ['remitted_to_finance', 'awaiting_frontdesk_payment'], true)) {
            return response()->json(['message' => 'Only remitted payments can be rejected by finance.'], 409);
        }

        $payment->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => Carbon::now(),
            'finance_received_by' => $request->user()->id,
            'finance_received_at' => Carbon::now(),
            'finance_notes' => $request->rejection_reason,
        ]);

        if ($payment->application) {
            $payment->application->update([
                'status' => 'pending_payment',
                'rejection_reason' => $request->rejection_reason,
                'approved_by' => null,
                'approved_at' => null,
            ]);
        }

        return response()->json([
            'message' => 'Payment rejected.',
            'payment' => $payment->fresh(['application']),
        ], 200);
    }

    private function resolveTrainingCenterId(User $user): ?int
    {
        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }

        return $user->training_center_id;
    }

    private function generateReceiptNumber(): string
    {
        return 'RCPT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
