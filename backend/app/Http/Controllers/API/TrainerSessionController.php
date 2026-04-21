<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\TrainerSession;
use App\Models\TrainerSessionAttendance;
use App\Models\TrainerSessionBooking;
use App\Models\HrEmployee;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TrainerSessionController extends Controller
{
    private function canCreateTrainingSession(Request $request): bool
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

    private function getTrainingCenterId(Request $request): ?int
    {
        $user = $request->user();

        if ($user->isOwner()) {
            return $user->trainingCenter?->id
                ?? $user->belongsToTrainingCenter?->id
                ?? ($user->training_center_id ? (int) $user->training_center_id : null);
        }

        return $user->training_center_id
            ? (int) $user->training_center_id
            : ($user->belongsToTrainingCenter?->id ? (int) $user->belongsToTrainingCenter->id : null);
    }

    public function index(Request $request): JsonResponse
    {
        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json([], 200);
        }

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'trainer_id' => 'nullable|exists:users,id',
        ]);

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;

        $query = TrainerSession::where('training_center_id', $trainingCenterId)
            ->with(['attendance', 'trainer', 'activePaidBookings.member.settings:user_id,profile_photo'])
            ->withCount(['activePaidBookings as booked_count'])
            ->orderBy('start_at', 'asc');

        if ($startDate && $endDate) {
            $query->whereBetween('start_at', [$startDate, $endDate]);
        }

        if ($request->filled('trainer_id')) {
            $query->where('trainer_id', $request->input('trainer_id'));
        } elseif ($request->user()->isEmployee()) {
            $query->where('trainer_id', $request->user()->id);
        }

        $sessions = $query->get();

        // Bulk-load approved membership applications for booked members to get weight/division
        $bookingMemberIds = $sessions
            ->flatMap(fn ($s) => $s->activePaidBookings->pluck('member_id'))
            ->filter()->unique()->values();

        if ($bookingMemberIds->isNotEmpty()) {
            $memberProfiles = MembershipApplication::query()
                ->whereIn('user_id', $bookingMemberIds)
                ->where('training_center_id', $trainingCenterId)
                ->where('status', 'approved')
                ->orderByDesc('approved_at')
                ->get()
                ->groupBy('user_id');

            foreach ($sessions as $session) {
                foreach ($session->activePaidBookings as $booking) {
                    $profile = optional($memberProfiles->get($booking->member_id))->first();
                    if ($booking->member) {
                        $booking->member->setAttribute('weight_kg', $profile?->weight_kg);
                        $booking->member->setAttribute('weight_division_name', $profile?->weight_division_name);
                        $booking->member->setAttribute('profile_photo_url', $booking->member->settings?->profile_photo);
                    }
                }
            }
        }

        return response()->json($sessions);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$this->canCreateTrainingSession($request)) {
            return response()->json(['error' => 'Only staff/employees with training management permissions can create sessions.'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json(['error' => 'Training center not found'], 400);
        }

        $validated = $request->validate([
            'trainer_id' => 'required|exists:users,id',
            'type' => 'required|in:class,coaching',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'max_capacity' => 'required|integer|min:1',
            'session_fee' => 'nullable|numeric|min:0',
            'class_name' => 'nullable|string|max:100',
            'class_level' => 'nullable|in:beginner,intermediate,advanced',
            'is_recurring' => 'nullable|boolean',
            'recurrence_days' => 'nullable|array',
            'recurrence_days.*' => 'integer|min:0|max:6',
            'recurrence_until' => 'nullable|date',
            'recurrence_count' => 'nullable|integer|min:1|max:365',
        ]);

        $startAt = Carbon::parse($validated['start_at'], 'Asia/Manila');
        $endAt = Carbon::parse($validated['end_at'], 'Asia/Manila');

        if ($endAt->lessThanOrEqualTo($startAt)) {
            return response()->json(['error' => 'End time must be after start time.'], 422);
        }

        $recurrenceError = $this->validateRecurrence($validated, $startAt);
        if ($recurrenceError) {
            return response()->json(['error' => $recurrenceError], 422);
        }

        $occurrences = $this->buildOccurrences($startAt, $endAt, $validated);

        foreach ($occurrences as [$occurrenceStart, $occurrenceEnd]) {
            if ($this->hasSessionConflict($trainingCenterId, (int) $validated['trainer_id'], $occurrenceStart, $occurrenceEnd)) {
                return response()->json([
                    'error' => 'Trainer already has a session that overlaps this time.',
                ], 422);
            }
        }

        $created = [];
        foreach ($occurrences as [$occurrenceStart, $occurrenceEnd]) {
            $created[] = TrainerSession::create([
                'training_center_id' => $trainingCenterId,
                'trainer_id' => $validated['trainer_id'],
                'type' => $validated['type'],
                'start_at' => $occurrenceStart,
                'end_at' => $occurrenceEnd,
                'max_capacity' => $validated['max_capacity'],
                'session_fee' => $validated['session_fee'] ?? 0,
                'class_name' => $validated['class_name'] ?? null,
                'class_level' => $validated['class_level'] ?? null,
                'status' => 'scheduled',
                'created_by' => $request->user()->id,
            ]);
        }

        if (count($created) === 1) {
            return response()->json($created[0], 201);
        }

        return response()->json(['data' => $created], 201);
    }

    public function storeSelf(Request $request): JsonResponse
    {
        if (!$this->canCreateTrainingSession($request)) {
            return response()->json(['error' => 'Only staff/employees with training management permissions can create sessions.'], 403);
        }

        $user = $request->user();

        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json(['error' => 'Training center not found'], 400);
        }

        $validated = $request->validate([
            'type' => 'required|in:class,coaching',
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date',
            'date' => 'nullable|date',
            'start_time' => 'nullable|string',
            'end_time' => 'nullable|string',
            'max_capacity' => 'required|integer|min:1',
            'session_fee' => 'nullable|numeric|min:0',
            'class_name' => 'nullable|string|max:100',
            'class_level' => 'nullable|in:beginner,intermediate,advanced',
            'is_recurring' => 'nullable|boolean',
            'recurrence_days' => 'nullable|array',
            'recurrence_days.*' => 'integer|min:0|max:6',
            'recurrence_until' => 'nullable|date',
            'recurrence_count' => 'nullable|integer|min:1|max:365',
        ]);

        $startAt = $validated['start_at'] ?? null;
        $endAt = $validated['end_at'] ?? null;

        if (!$startAt || !$endAt) {
            $date = $validated['date'] ?? null;
            $startTime = $validated['start_time'] ?? null;
            $endTime = $validated['end_time'] ?? null;

            if (!$date || !$startTime || !$endTime) {
                return response()->json(['error' => 'Start and end times are required.'], 422);
            }

            $startAt = Carbon::parse($date . ' ' . $startTime, 'Asia/Manila');
            $endAt = Carbon::parse($date . ' ' . $endTime, 'Asia/Manila');
        } else {
            $startAt = Carbon::parse($startAt, 'Asia/Manila');
            $endAt = Carbon::parse($endAt, 'Asia/Manila');
        }

        if ($endAt->lessThanOrEqualTo($startAt)) {
            return response()->json(['error' => 'End time must be after start time.'], 422);
        }

        $recurrenceError = $this->validateRecurrence($validated, $startAt);
        if ($recurrenceError) {
            return response()->json(['error' => $recurrenceError], 422);
        }

        $occurrences = $this->buildOccurrences($startAt, $endAt, $validated);

        foreach ($occurrences as [$occurrenceStart, $occurrenceEnd]) {
            if ($this->hasSessionConflict($trainingCenterId, $user->id, $occurrenceStart, $occurrenceEnd)) {
                return response()->json([
                    'error' => 'You already have a session that overlaps this time.',
                ], 422);
            }
        }

        $created = [];
        foreach ($occurrences as [$occurrenceStart, $occurrenceEnd]) {
            $created[] = TrainerSession::create([
                'training_center_id' => $trainingCenterId,
                'trainer_id' => $user->id,
                'type' => $validated['type'],
                'start_at' => $occurrenceStart,
                'end_at' => $occurrenceEnd,
                'max_capacity' => $validated['max_capacity'],
                'session_fee' => $validated['session_fee'] ?? 0,
                'class_name' => $validated['class_name'] ?? null,
                'class_level' => $validated['class_level'] ?? null,
                'status' => 'scheduled',
                'created_by' => $user->id,
            ]);
        }

        if (count($created) === 1) {
            return response()->json($created[0], 201);
        }

        return response()->json(['data' => $created], 201);
    }

    public function checkIn(Request $request, $id): JsonResponse
    {
        $trainingCenterId = $this->getTrainingCenterId($request);
        $session = TrainerSession::where('training_center_id', $trainingCenterId)->findOrFail($id);

        if ($request->user()->isEmployee() && $session->trainer_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'check_in_at' => 'required|string',
        ]);

        $sessionStart = Carbon::parse($session->start_at, 'Asia/Manila');
        $sessionEnd = Carbon::parse($session->end_at, 'Asia/Manila');
        $todayInManila = Carbon::now('Asia/Manila')->toDateString();

        if ($sessionStart->toDateString() !== $todayInManila) {
            return response()->json([
                'error' => 'You can only check in for sessions scheduled today.',
            ], 422);
        }

        $checkInAt = $this->normalizeSessionTime($validated['check_in_at'], $sessionStart, $sessionEnd, false);

        $hasPaidBookings = TrainerSessionBooking::query()
            ->where('session_id', $session->id)
            ->where('payment_status', 'paid')
            ->whereIn('status', ['booked', 'attended'])
            ->exists();

        if (!$hasPaidBookings) {
            return response()->json([
                'error' => 'No paid member booking found for this class. Trainer attendance is booking-based.',
            ], 422);
        }

        $trainer = User::find($session->trainer_id);
        $hireDate = $trainer ? $this->getHireDate($trainer) : null;
        if ($hireDate && $checkInAt->lessThan($hireDate->startOfDay())) {
            return response()->json([
                'error' => 'Check-in date cannot be before the hire date.',
            ], 422);
        }

        $attendance = TrainerSessionAttendance::firstOrCreate(
            [
                'session_id' => $session->id,
                'trainer_id' => $session->trainer_id,
            ],
            [
                'training_center_id' => $trainingCenterId,
                'trainer_name' => $trainer ? trim(($trainer->first_name ?? '') . ' ' . ($trainer->last_name ?? '')) : null,
                'check_in' => $checkInAt,
            ]
        );

        if (!$attendance->check_in) {
            $attendance->update([
                'check_in' => $checkInAt,
                'training_center_id' => $attendance->training_center_id ?? $trainingCenterId,
                'trainer_name' => $attendance->trainer_name ?? ($trainer ? trim(($trainer->first_name ?? '') . ' ' . ($trainer->last_name ?? '')) : null),
            ]);
        }

        if ($session->status !== 'completed') {
            $session->update(['status' => 'ongoing']);
        }

        return response()->json($attendance);
    }

    public function checkOut(Request $request, $id): JsonResponse
    {
        $trainingCenterId = $this->getTrainingCenterId($request);
        $session = TrainerSession::where('training_center_id', $trainingCenterId)->findOrFail($id);

        if ($request->user()->isEmployee() && $session->trainer_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'check_out_at' => 'required|string',
        ]);

        $sessionStart = Carbon::parse($session->start_at, 'Asia/Manila');
        $sessionEnd = Carbon::parse($session->end_at, 'Asia/Manila');
        $todayInManila = Carbon::now('Asia/Manila')->toDateString();

        if ($sessionStart->toDateString() !== $todayInManila) {
            return response()->json([
                'error' => 'You can only check out for sessions scheduled today.',
            ], 422);
        }

        $attendance = TrainerSessionAttendance::firstOrCreate(
            [
                'session_id' => $session->id,
                'trainer_id' => $session->trainer_id,
            ]
        );

        $checkOut = $this->normalizeSessionTime($validated['check_out_at'], $sessionStart, $sessionEnd, true);
        $checkIn = $attendance->check_in ? Carbon::parse($attendance->check_in) : null;

        if (!$checkIn) {
            return response()->json(['error' => 'Please check in first.'], 422);
        }

        $trainer = User::find($session->trainer_id);
        $hireDate = $trainer ? $this->getHireDate($trainer) : null;
        if ($hireDate && $checkOut->lessThan($hireDate->startOfDay())) {
            return response()->json([
                'error' => 'Check-out date cannot be before the hire date.',
            ], 422);
        }

        if ($checkOut->lessThan($checkIn)) {
            return response()->json(['error' => 'Check-out time cannot be earlier than check-in time'], 422);
        }

        $minutesWorked = max(0, $checkIn->diffInMinutes($checkOut));

        $attendance->update([
            'check_out' => $checkOut,
            'minutes_worked' => $minutesWorked,
            'training_center_id' => $attendance->training_center_id ?? $trainingCenterId,
            'trainer_name' => $attendance->trainer_name ?? ($trainer ? trim(($trainer->first_name ?? '') . ' ' . ($trainer->last_name ?? '')) : null),
        ]);

        TrainerSessionBooking::query()
            ->where('session_id', $session->id)
            ->where('payment_status', 'paid')
            ->where('status', 'booked')
            ->update([
                'status' => 'attended',
                'attended_at' => now(),
            ]);

        $session->update(['status' => 'completed']);

        return response()->json($attendance);
    }

    public function updateDetails(Request $request, $id): JsonResponse
    {
        $trainingCenterId = $this->getTrainingCenterId($request);
        $session = TrainerSession::where('training_center_id', $trainingCenterId)->findOrFail($id);

        if ($request->user()->isEmployee() && $session->trainer_id !== $request->user()->id) {
            $hrEmployee = HrEmployee::where('id', $session->trainer_id)->first();
            if (!$hrEmployee || strtolower($hrEmployee->email) !== strtolower($request->user()->email)) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $validated = $request->validate([
            'class_name' => 'required|string|max:100',
            'class_level' => 'required|in:beginner,intermediate,advanced',
        ]);

        $session->update([
            'class_name' => $validated['class_name'],
            'class_level' => $validated['class_level'],
        ]);

        return response()->json($session);
    }

    public function cancel(Request $request, $id): JsonResponse
    {
        $trainingCenterId = $this->getTrainingCenterId($request);
        $session = TrainerSession::where('training_center_id', $trainingCenterId)
            ->with(['bookings'])
            ->findOrFail($id);

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|min:5|max:1000',
        ]);

        if ($session->status === 'cancelled') {
            return response()->json(['error' => 'This class is already cancelled.'], 409);
        }

        if ($session->status === 'completed') {
            return response()->json(['error' => 'Completed classes can no longer be cancelled.'], 409);
        }

        $reason = trim((string) $validated['cancellation_reason']);

        DB::transaction(function () use ($session, $reason) {
            $session->update([
                'status' => 'cancelled',
            ]);

            $bookingsToCancel = TrainerSessionBooking::query()
                ->where('session_id', $session->id)
                ->where('payment_status', 'paid')
                ->whereIn('status', ['booked', 'attended'])
                ->get();

            foreach ($bookingsToCancel as $booking) {
                /** @var TrainerSessionBooking $booking */
                $booking->update(['status' => 'cancelled']);

                Notification::create([
                    'user_id' => $booking->member_id,
                    'training_center_id' => $session->training_center_id,
                    'type' => 'trainer_session_cancelled',
                    'title' => 'Class Cancelled',
                    'message' => sprintf(
                        "%s scheduled on %s has been cancelled. Reason: %s",
                        $session->class_name ?: 'A class you booked',
                        Carbon::parse($session->start_at)->format('M d, Y h:i A'),
                        $reason
                    ),
                    'data' => [
                        'trainer_session_id' => $session->id,
                        'reason' => $reason,
                        'start_at' => $session->start_at,
                        'end_at' => $session->end_at,
                    ],
                    'is_read' => false,
                ]);
            }
        });

        return response()->json([
            'message' => 'Class cancelled successfully. Booked members have been notified.',
            'session' => $session->fresh(['attendance', 'trainer'])->loadCount(['activePaidBookings as booked_count']),
        ]);
    }

    private function getHireDate(User $user): ?Carbon
    {
        if (!empty($user->hire_date)) {
            return Carbon::parse($user->hire_date);
        }

        $hrEmployee = HrEmployee::where('email', $user->email)->first();
        if ($hrEmployee && $hrEmployee->hire_date) {
            return Carbon::parse($hrEmployee->hire_date);
        }

        return null;
    }

    private function normalizeSessionTime($input, Carbon $sessionStart, Carbon $sessionEnd, bool $preferEndDate): Carbon
    {
        $startDate = $sessionStart->toDateString();
        $endDate = $sessionEnd->toDateString();
        $crossesMidnight = $endDate !== $startDate;

        $startMinutes = ((int) $sessionStart->format('H')) * 60 + (int) $sessionStart->format('i');

        $chooseDate = function (int $minutes) use ($startMinutes, $startDate, $endDate, $crossesMidnight, $preferEndDate) {
            if ($preferEndDate && $crossesMidnight && $minutes < $startMinutes) {
                return $endDate;
            }
            return $startDate;
        };

        if (is_string($input)) {
            // If time-only (HH:MM), combine with session date.
            if (preg_match('/^\d{1,2}:\d{2}$/', $input)) {
                [$h, $m] = array_map('intval', explode(':', $input));
                $minutes = $h * 60 + $m;
                $date = $chooseDate($minutes);
                return Carbon::parse($date . ' ' . $input);
            }

            // If datetime-like string, extract the time component and combine with session date.
            if (preg_match('/T(\d{1,2}:\d{2})/', $input, $match)) {
                [$h, $m] = array_map('intval', explode(':', $match[1]));
                $minutes = $h * 60 + $m;
                $date = $chooseDate($minutes);
                return Carbon::parse($date . ' ' . $match[1]);
            }
            if (preg_match('/\b(\d{1,2}:\d{2})\b/', $input, $match)) {
                [$h, $m] = array_map('intval', explode(':', $match[1]));
                $minutes = $h * 60 + $m;
                $date = $chooseDate($minutes);
                return Carbon::parse($date . ' ' . $match[1]);
            }
        }

        // Fallback: parse then force to session date with parsed time.
        $parsed = Carbon::parse($input);
        $fallbackMinutes = ((int) $parsed->format('H')) * 60 + (int) $parsed->format('i');
        $date = $chooseDate($fallbackMinutes);
        return Carbon::parse($date . ' ' . $parsed->format('H:i'));
    }

    private function validateRecurrence(array $validated, Carbon $startAt): ?string
    {
        $isRecurring = filter_var($validated['is_recurring'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (!$isRecurring) {
            return null;
        }

        $hasUntil = !empty($validated['recurrence_until']);
        $hasCount = !empty($validated['recurrence_count']);

        if (!$hasUntil && !$hasCount) {
            return 'Recurring schedules need an end date or a repeat count.';
        }

        if ($hasUntil) {
            $until = Carbon::parse($validated['recurrence_until'])->endOfDay();
            if ($until->lessThan($startAt->copy()->startOfDay())) {
                return 'Recurring end date must be on or after the start date.';
            }
        }

        return null;
    }

    private function buildOccurrences(Carbon $startAt, Carbon $endAt, array $validated): array
    {
        $isRecurring = filter_var($validated['is_recurring'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (!$isRecurring) {
            return [[$startAt, $endAt]];
        }

        $days = $validated['recurrence_days'] ?? [];
        $days = array_values(array_unique(array_map('intval', $days)));
        if (count($days) === 0) {
            $days = [$startAt->dayOfWeek];
        }

        $until = null;
        if (!empty($validated['recurrence_until'])) {
            $until = Carbon::parse($validated['recurrence_until'])->endOfDay();
        }

        $countLimit = $validated['recurrence_count'] ?? null;
        $maxOccurrences = $countLimit ? min((int) $countLimit, 365) : 365;

        $startTime = $startAt->format('H:i');
        $endTime = $endAt->format('H:i');

        $occurrences = [];
        $cursor = $startAt->copy()->startOfDay();

        while (true) {
            if ($until && $cursor->greaterThan($until)) {
                break;
            }

            if (in_array($cursor->dayOfWeek, $days, true)) {
                $occurrenceStart = Carbon::parse($cursor->toDateString() . ' ' . $startTime);
                $occurrenceEnd = Carbon::parse($cursor->toDateString() . ' ' . $endTime);

                if ($occurrenceEnd->lessThanOrEqualTo($occurrenceStart)) {
                    $occurrenceEnd = $occurrenceEnd->addDay();
                }

                $occurrences[] = [$occurrenceStart, $occurrenceEnd];

                if (count($occurrences) >= $maxOccurrences) {
                    break;
                }
            }

            $cursor->addDay();
            if (!$until && count($occurrences) >= $maxOccurrences) {
                break;
            }
        }

        return $occurrences;
    }

    private function hasSessionConflict(int $trainingCenterId, int $trainerId, Carbon $startAt, Carbon $endAt): bool
    {
        return TrainerSession::where('training_center_id', $trainingCenterId)
            ->where('trainer_id', $trainerId)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startAt, $endAt) {
                $query->where('start_at', '<', $endAt)
                    ->where('end_at', '>', $startAt);
            })
            ->exists();
    }
}
