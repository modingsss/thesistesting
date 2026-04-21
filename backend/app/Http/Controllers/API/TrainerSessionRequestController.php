<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\Notification;
use App\Models\TrainerSession;
use App\Models\TrainerSessionBooking;
use App\Models\TrainerSessionRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use DateTimeInterface;

class TrainerSessionRequestController extends Controller
{
    private function canManageTrainingSessions(Request $request): bool
    {
        $user = $request->user();
        if (!$user->isEmployee()) {
            return false;
        }

        $permissionNames = array_map(
            static fn ($name) => strtolower((string) $name),
            $user->getAllPermissions()->pluck('name')->toArray()
        );

        return count(array_intersect($permissionNames, [
            'training_sessions_manage',
            'training_sessions_approve_reject',
            'training_sessions_full_access',
        ])) > 0;
    }

    public function memberTrainerOptions(Request $request): JsonResponse
    {
        $member = $request->user();
        $approvedCenterIds = $this->activeMembershipCenterIds($member);

        if ($approvedCenterIds->isEmpty()) {
            return response()->json([]);
        }

        $assetBase = rtrim($request->getSchemeAndHttpHost(), '/');

        $trainers = User::query()
            ->whereIn('training_center_id', $approvedCenterIds)
            ->where('id', '!=', $member->id)
            ->where(function ($query) {
                $query->where('role', 'trainer')
                    ->orWhereHas('roles', function ($roles) {
                        $roles->where('name', 'like', '%trainer%');
                    })
                    ->orWhereHas('permissions', function ($permissions) {
                        $permissions->where('name', 'like', 'training_sessions_%');
                    });
            })
            ->with(['settings:user_id,profile_photo,specialization'])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name', 'email', 'training_center_id'])
            ->map(function ($trainer) use ($assetBase) {
                $photo = $trainer->settings?->profile_photo;
                return [
                    'id' => $trainer->id,
                    'first_name' => $trainer->first_name,
                    'last_name' => $trainer->last_name,
                    'email' => $trainer->email,
                    'training_center_id' => $trainer->training_center_id,
                    'specialization' => $trainer->settings?->specialization,
                    'profile_photo_url' => $photo
                        ? (str_starts_with($photo, 'http') ? $photo : $assetBase . Storage::url($photo))
                        : null,
                ];
            });

        return response()->json($trainers);
    }

    public function memberIndex(Request $request): JsonResponse
    {
        $rows = TrainerSessionRequest::query()
            ->with([
                'trainer:id,first_name,last_name,email',
                'trainingCenter:id,center_name',
                'sparringPartnerMember:id,first_name,last_name,email',
                'scheduledSession:id,trainer_session_request_id,training_center_id,trainer_id,type,class_name,class_level,start_at,end_at,status',
            ])
            ->where('member_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json($rows);
    }

    public function memberStore(Request $request): JsonResponse
    {
        $member = $request->user();

        $validated = $request->validate([
            'trainer_id' => 'required|exists:users,id',
            'request_type' => 'required|in:class,sparring',
            'sparring_with' => 'nullable|in:trainer,member',
            'preferred_date' => 'nullable|date',
            'preferred_start_time' => 'nullable|date_format:H:i',
            'preferred_end_time' => 'nullable|date_format:H:i|after:preferred_start_time',
            'goals' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validated['request_type'] === 'sparring' && empty($validated['sparring_with'])) {
            return response()->json(['message' => 'Sparring request must specify who you want to spar with.'], 422);
        }

        if (($validated['request_type'] ?? null) !== 'sparring') {
            $validated['sparring_with'] = null;
        }

        $approvedCenterIds = $this->activeMembershipCenterIds($member);

        if ($approvedCenterIds->isEmpty()) {
            return response()->json(['message' => 'You need an active membership to submit trainer requests.'], 403);
        }

        $trainer = User::query()->where('id', $validated['trainer_id'])->first();
        if (!$trainer || !$trainer->training_center_id || !$approvedCenterIds->contains((int) $trainer->training_center_id)) {
            return response()->json(['message' => 'Selected trainer is not from your active membership center.'], 422);
        }

        $created = TrainerSessionRequest::create([
            'member_id' => $member->id,
            'training_center_id' => $trainer->training_center_id,
            'trainer_id' => $trainer->id,
            'request_type' => $validated['request_type'],
            'sparring_with' => $validated['sparring_with'] ?? null,
            'sparring_partner_member_id' => null,
            'preferred_date' => $validated['preferred_date'] ?? null,
            'preferred_start_time' => $validated['preferred_start_time'] ?? null,
            'preferred_end_time' => $validated['preferred_end_time'] ?? null,
            'goals' => $validated['goals'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        $memberFullName = trim(($member->first_name ?? '') . ' ' . ($member->last_name ?? ''));
        $requestTypeLabel = $validated['request_type'] === 'sparring' ? 'sparring session' : 'class session';

        Notification::create([
            'user_id' => $trainer->id,
            'training_center_id' => $trainer->training_center_id,
            'type' => 'trainer_session_request',
            'title' => 'New Member Session Request',
            'message' => sprintf(
                '%s requested a %s with you.',
                $memberFullName !== '' ? $memberFullName : ($member->name ?? $member->email ?? 'A member'),
                $requestTypeLabel
            ),
            'data' => [
                'trainer_session_request_id' => $created->id,
                'member_id' => $member->id,
                'trainer_id' => $trainer->id,
                'request_type' => $validated['request_type'],
                'preferred_date' => $validated['preferred_date'] ?? null,
                'preferred_start_time' => $validated['preferred_start_time'] ?? null,
                'preferred_end_time' => $validated['preferred_end_time'] ?? null,
            ],
            'is_read' => false,
        ]);

        return response()->json($created->load(['trainer:id,first_name,last_name,email', 'trainingCenter:id,center_name', 'sparringPartnerMember:id,first_name,last_name,email']), 201);
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = TrainerSessionRequest::query()
            ->with([
                'member:id,first_name,last_name,email',
                'trainer:id,first_name,last_name,email',
                'trainingCenter:id,center_name',
                'sparringPartnerMember:id,first_name,last_name,email',
                'decidedBy:id,first_name,last_name,email',
                'scheduledSession:id,trainer_session_request_id,training_center_id,trainer_id,type,class_name,class_level,start_at,end_at,status',
            ])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at');

        if ($user->isOwner()) {
            $trainingCenterId = $user->trainingCenter?->id;
            if (!$trainingCenterId) {
                return response()->json([]);
            }
            $query->where('training_center_id', $trainingCenterId);
        } elseif ($user->isEmployee()) {
            $query->where('trainer_id', $user->id);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('status')) {
            $status = (string) $request->input('status');
            if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
                $query->where('status', $status);
            }
        }

        $rows = $query->get();

        $membershipProfiles = MembershipApplication::query()
            ->whereIn('training_center_id', $rows->pluck('training_center_id')->filter()->unique()->values())
            ->whereIn('user_id', $rows->pluck('member_id')->filter()->unique()->values())
            ->where('status', 'approved')
            ->orderByDesc('approved_at')
            ->get()
            ->groupBy(fn (MembershipApplication $application) => $application->training_center_id . '|' . $application->user_id);

        $rows->each(function (TrainerSessionRequest $item) use ($membershipProfiles) {
            $key = $item->training_center_id . '|' . $item->member_id;
            $profile = optional($membershipProfiles->get($key))->first(fn (MembershipApplication $application) => $application->membershipIsActive())
                ?? optional($membershipProfiles->get($key))->first();

            $item->setAttribute('member_weight_kg', $profile?->weight_kg);
            $item->setAttribute('member_weight_division_name', $profile?->weight_division_name);
            $item->setAttribute('member_weight_division_code', $profile?->weight_division_code);
            $item->setAttribute('member_combat_sport', $profile?->combat_sport);
        });

        return response()->json($rows);
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        if (!$this->canManageTrainingSessions($request)) {
            return response()->json(['message' => 'Only staff/employees with training management permissions can create class or session schedules.'], 403);
        }

        $item = $this->resolveScopedRequest($request, $id);
        if (!$item) {
            return response()->json(['message' => 'Request not found.'], 404);
        }

        if ($item->status !== 'pending') {
            return response()->json(['message' => 'Only pending requests can be approved.'], 409);
        }

        $validated = $request->validate([
            'decision_note' => 'nullable|string|max:1000',
            'sparring_partner_member_id' => 'nullable|exists:users,id',
        ]);

        [$scheduledStart, $scheduledEnd] = $this->resolveApprovedSchedule($item);
        if (!$scheduledStart || !$scheduledEnd) {
            return response()->json([
                'message' => 'Request must include preferred date, start time, and end time before approval.',
            ], 422);
        }

        $hasConflict = TrainerSession::query()
            ->where('training_center_id', $item->training_center_id)
            ->where('trainer_id', $item->trainer_id)
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->where('start_at', '<', $scheduledEnd)
            ->where('end_at', '>', $scheduledStart)
            ->exists();

        if ($hasConflict) {
            return response()->json([
                'message' => 'Trainer already has a scheduled session in the selected time range.',
            ], 409);
        }

        $sparringPartnerMemberId = null;
        if ($item->request_type === 'sparring' && $item->sparring_with === 'member') {
            $sparringPartnerMemberId = (int) ($validated['sparring_partner_member_id'] ?? 0);
            if ($sparringPartnerMemberId <= 0) {
                return response()->json(['message' => 'Trainer must assign a member sparring partner before approval.'], 422);
            }

            if ($sparringPartnerMemberId === (int) $item->member_id) {
                return response()->json(['message' => 'Please assign a different member as sparring partner.'], 422);
            }

            if (!$this->isActiveMemberInCenter($sparringPartnerMemberId, (int) $item->training_center_id)) {
                return response()->json(['message' => 'Assigned sparring partner must be an active member of this training center.'], 422);
            }
        }

        // Keep trainer-request approvals in the class stream so owner class dashboards include both class and sparring requests.
        $sessionType = 'class';
        $sessionName = $item->request_type === 'class'
            ? 'Requested Class Session'
            : 'Requested Sparring Session';

        $maxCapacity = ($item->request_type === 'sparring' && $item->sparring_with === 'member') ? 2 : 1;

        $createdSession = TrainerSession::create([
            'training_center_id' => $item->training_center_id,
            'trainer_id' => $item->trainer_id,
            'type' => $sessionType,
            'class_name' => $sessionName,
            'class_level' => 'intermediate',
            'start_at' => $scheduledStart,
            'end_at' => $scheduledEnd,
            'max_capacity' => $maxCapacity,
            'session_fee' => 0,
            'status' => 'scheduled',
            'created_by' => $request->user()->id,
            'trainer_session_request_id' => $item->id,
            'requested_member_id' => $item->member_id,
        ]);

        TrainerSessionBooking::create([
            'session_id' => $createdSession->id,
            'member_id' => $item->member_id,
            'training_center_id' => $item->training_center_id,
            'amount_paid' => 0,
            'payment_status' => 'paid',
            'status' => 'booked',
            'payment_reference' => 'member-request-auto-booked',
            'booked_at' => Carbon::now(),
        ]);

        if ($item->request_type === 'sparring' && $item->sparring_with === 'member' && $sparringPartnerMemberId) {
            TrainerSessionBooking::create([
                'session_id' => $createdSession->id,
                'member_id' => $sparringPartnerMemberId,
                'training_center_id' => $item->training_center_id,
                'amount_paid' => 0,
                'payment_status' => 'paid',
                'status' => 'booked',
                'payment_reference' => 'member-request-auto-booked-partner',
                'booked_at' => Carbon::now(),
            ]);
        }

        $item->update([
            'status' => 'approved',
            'decision_note' => $validated['decision_note'] ?? null,
            'sparring_partner_member_id' => $sparringPartnerMemberId,
            'decided_by' => $request->user()->id,
            'decided_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Trainer request approved and session scheduled.',
            'request' => $item->fresh([
                'member:id,first_name,last_name,email',
                'trainer:id,first_name,last_name,email',
                'trainingCenter:id,center_name',
                'sparringPartnerMember:id,first_name,last_name,email',
                'decidedBy:id,first_name,last_name,email',
                'scheduledSession:id,trainer_session_request_id,training_center_id,trainer_id,type,class_name,class_level,start_at,end_at,status',
            ]),
            'session' => $createdSession,
        ]);
    }

    public function memberOptions(Request $request, int $id): JsonResponse
    {
        $item = $this->resolveScopedRequest($request, $id);
        if (!$item) {
            return response()->json(['message' => 'Request not found.'], 404);
        }

        $activeMemberships = MembershipApplication::query()
            ->with(['member:id,first_name,last_name,email'])
            ->where('training_center_id', $item->training_center_id)
            ->where('status', 'approved')
            ->orderByDesc('approved_at')
            ->get()
            ->filter(fn (MembershipApplication $application) => $application->membershipIsActive())
            ->filter(fn (MembershipApplication $application) => (int) $application->user_id !== (int) $item->member_id)
            ->unique('user_id')
            ->values();

        $activeMembers = $activeMemberships
            ->map(function (MembershipApplication $application) {
                $member = $application->member;
                if (!$member) {
                    return null;
                }

                $fullName = trim(($member->first_name ?? '') . ' ' . ($member->last_name ?? ''));
                return [
                    'id' => $member->id,
                    'name' => $fullName !== '' ? $fullName : ($member->name ?: $member->email),
                    'email' => $member->email,
                    'weight_kg' => $application->weight_kg,
                    'weight_division_name' => $application->weight_division_name,
                    'weight_division_code' => $application->weight_division_code,
                    'combat_sport' => $application->combat_sport,
                ];
            })
            ->filter()
            ->values();

        return response()->json($activeMembers);
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $item = $this->resolveScopedRequest($request, $id);
        if (!$item) {
            return response()->json(['message' => 'Request not found.'], 404);
        }

        if ($item->status !== 'pending') {
            return response()->json(['message' => 'Only pending requests can be rejected.'], 409);
        }

        $validated = $request->validate([
            'decision_note' => 'required|string|min:5|max:1000',
        ]);

        $item->update([
            'status' => 'rejected',
            'decision_note' => $validated['decision_note'],
            'decided_by' => $request->user()->id,
            'decided_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Trainer request rejected.',
            'request' => $item->fresh(['member:id,first_name,last_name,email', 'trainer:id,first_name,last_name,email', 'trainingCenter:id,center_name', 'sparringPartnerMember:id,first_name,last_name,email', 'decidedBy:id,first_name,last_name,email']),
        ]);
    }

    private function activeMembershipCenterIds(User $member)
    {
        return MembershipApplication::query()
            ->with('membershipFee')
            ->where('user_id', $member->id)
            ->where('status', 'approved')
            ->get()
            ->filter(fn (MembershipApplication $application) => $application->membershipIsActive())
            ->pluck('training_center_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
    }

    private function resolveScopedRequest(Request $request, int $id): ?TrainerSessionRequest
    {
        $user = $request->user();

        $query = TrainerSessionRequest::query()->where('id', $id);

        if ($user->isOwner()) {
            $trainingCenterId = $user->trainingCenter?->id;
            if (!$trainingCenterId) {
                return null;
            }
            $query->where('training_center_id', $trainingCenterId);
        } elseif ($user->isEmployee()) {
            $query->where('trainer_id', $user->id);
        } else {
            return null;
        }

        return $query->first();
    }

    private function isActiveMemberInCenter(int $memberId, int $trainingCenterId): bool
    {
        return MembershipApplication::query()
            ->with('membershipFee')
            ->where('user_id', $memberId)
            ->where('training_center_id', $trainingCenterId)
            ->where('status', 'approved')
            ->get()
            ->contains(fn (MembershipApplication $application) => $application->membershipIsActive());
    }

    private function resolveApprovedSchedule(TrainerSessionRequest $item): array
    {
        $scheduledDate = $item->preferred_date;
        $scheduledStartTime = $item->preferred_start_time;
        $scheduledEndTime = $item->preferred_end_time;

        if (!$scheduledDate || !$scheduledStartTime || !$scheduledEndTime) {
            return [null, null];
        }

        $startTime = substr((string) $scheduledStartTime, 0, 5);
        $endTime = substr((string) $scheduledEndTime, 0, 5);
        if (!preg_match('/^\d{2}:\d{2}$/', $startTime) || !preg_match('/^\d{2}:\d{2}$/', $endTime)) {
            return [null, null];
        }

        $dateOnly = $this->normalizeDateOnly($scheduledDate);
        if (!$dateOnly) {
            return [null, null];
        }

        $scheduledStart = Carbon::parse($dateOnly . ' ' . $startTime, 'Asia/Manila');
        $scheduledEnd = Carbon::parse($dateOnly . ' ' . $endTime, 'Asia/Manila');

        if ($scheduledEnd->lessThanOrEqualTo($scheduledStart)) {
            return [null, null];
        }

        return [$scheduledStart, $scheduledEnd];
    }

    private function normalizeDateOnly($value): ?string
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        if (preg_match('/^(\d{4}-\d{2}-\d{2})/', $raw, $matches)) {
            return $matches[1];
        }

        try {
            return Carbon::parse($raw, 'Asia/Manila')->format('Y-m-d');
        } catch (\Throwable $exception) {
            return null;
        }
    }
}
