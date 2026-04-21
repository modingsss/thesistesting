<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\HrAttendance;
use App\Models\HrEmployee;
use App\Models\Notification;
use App\Models\HrOvertimeRequest;
use App\Models\TrainingCenter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeAttendanceController extends Controller
{
    private const ATTENDANCE_RADIUS_METERS = 150;

    /**
     * Get today's attendance record for the logged-in employee
     * This returns the most recent unchecked-out attendance record (even if from previous days for overnight shifts)
     */
    public function getTodayAttendance(Request $request)
    {
        $user = $request->user();

        $trainingCenterId = $this->getTrainingCenterId($request);
        $hrEmployee = $this->getHrEmployeeForUser($user, $trainingCenterId);

        if (!$hrEmployee) {
            return response()->json(['message' => 'Employee record not found.'], 404);
        }

        // Prioritize an unchecked-out record (even from previous dates),
        // then fall back to today's latest attendance.
        $today = Carbon::today('Asia/Manila')->toDateString();
        $attendance = HrAttendance::where('employee_id', $hrEmployee->id)
            ->whereNull('check_out')
            ->orderBy('date', 'desc')
            ->orderBy('check_in', 'desc')
            ->first();

        if (!$attendance) {
            $attendance = HrAttendance::where('employee_id', $hrEmployee->id)
                ->where('date', $today)
                ->orderBy('check_in', 'desc')
                ->first();
        }

        if ($attendance) {
            $attendance->hours_worked = $this->calculateHoursWorked($attendance);
            $attendance->overtime_request = $attendance->overtimeRequest;
        }

        return response()->json($attendance ?: ['message' => 'No active attendance record']);
    }

    /**
     * Check in (Record time in) - manual date & time required
     */
    public function checkIn(Request $request)
    {
        $user = $request->user();

        if (!$user->canMarkAttendance()) {
            return response()->json(['message' => 'Only employees, Human Resources, or Human Resources managers can check in'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);
        $hrEmployee = $this->getHrEmployeeForUser($user, $trainingCenterId);

        if (!$hrEmployee) {
            return response()->json(['message' => 'Employee record not found.'], 404);
        }

        [$locationAllowed, $locationError] = $this->validateAttendanceLocation($request, $trainingCenterId);
        if (!$locationAllowed) {
            return response()->json(['message' => $locationError], 422);
        }

        $checkInTime = Carbon::now('Asia/Manila');
        $attendanceDate = $checkInTime->toDateString();

        $existingActive = HrAttendance::where('employee_id', $hrEmployee->id)
            ->whereNull('check_out')
            ->orderBy('date', 'desc')
            ->first();

        if ($existingActive) {
            $openDate = $this->normalizeDateValue($existingActive->date);
            $this->createAttendanceCheckoutReminderNotification($user, $trainingCenterId, $existingActive);

            return response()->json([
                'message' => 'You still have an open attendance record from ' . Carbon::parse($openDate)->format('F j, Y') . '. Please check out first.',
                'data' => [
                    'requires_checkout' => true,
                    'attendance_id' => $existingActive->id,
                    'attendance_date' => $openDate,
                ],
            ], 409);
        }

        $existingForDate = HrAttendance::where('employee_id', $hrEmployee->id)
            ->where('date', $attendanceDate)
            ->first();

        if ($existingForDate) {
            return response()->json([
                'message' => 'You already completed attendance for today.'
            ], 409);
        }

        $hireDate = $this->getHireDate($user);
        if ($hireDate && $checkInTime->lessThan($hireDate->startOfDay())) {
            return response()->json([
                'message' => 'Check-in date cannot be before your hire date.',
            ], 422);
        }

        // Create attendance record with check-in
        $attendance = HrAttendance::create([
            'training_center_id' => $trainingCenterId,
            'employee_id' => $hrEmployee->id,
            'date' => $attendanceDate,
            'check_in' => $checkInTime->format('H:i:s'),
            'check_out' => null,
            'status' => 'present',
        ]);

        $attendance->hours_worked = $this->calculateHoursWorked($attendance);

        return response()->json([
            'message' => 'Checked in successfully',
            'data' => $attendance
        ], 201);
    }

    /**
     * Check out (Record time out) - manual date & time required
     * Works with overnight shifts - finds the unchecked-out attendance record regardless of date
     */
    public function checkOut(Request $request)
    {
        $user = $request->user();

        if (!$user->canMarkAttendance()) {
            return response()->json(['message' => 'Only employees, Human Resources, or Human Resources managers can check out'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);
        $hrEmployee = $this->getHrEmployeeForUser($user, $trainingCenterId);

        if (!$hrEmployee) {
            return response()->json(['message' => 'Employee record not found.'], 404);
        }

        [$locationAllowed, $locationError] = $this->validateAttendanceLocation($request, $trainingCenterId);
        if (!$locationAllowed) {
            return response()->json(['message' => $locationError], 422);
        }

        $attendance = HrAttendance::where('employee_id', $hrEmployee->id)
            ->whereNull('check_out')
            ->orderBy('date', 'desc')
            ->orderBy('check_in', 'desc')
            ->first();

        if (!$attendance) {
            $today = Carbon::today('Asia/Manila')->toDateString();
            $completed = HrAttendance::where('employee_id', $hrEmployee->id)
                ->where('date', $today)
                ->whereNotNull('check_out')
                ->exists();

            if ($completed) {
                return response()->json(['message' => 'You already checked out today.'], 409);
            }

            return response()->json(['message' => 'No active check-in record found. Please check in first.'], 404);
        }

        $attendanceDate = $this->normalizeDateValue($attendance->date);
        $nowInManila = Carbon::now('Asia/Manila');

        // If the attendance is from a previous day (forgotten checkout),
        // use the actual current datetime rather than forcing the checkout
        // time onto the original attendance date (which would make it appear
        // earlier than check-in when the clock has rolled over midnight).
        $isLateCheckout = $nowInManila->toDateString() !== $attendanceDate;
        if ($isLateCheckout) {
            // Record checkout at the actual current moment (full datetime)
            $checkOutTime = $nowInManila->copy();
        } else {
            $checkOutTime = Carbon::parse($attendanceDate . ' ' . $nowInManila->format('H:i:s'), 'Asia/Manila');
        }

        $hireDate = $this->getHireDate($user);
        if ($hireDate && $checkOutTime->lessThan($hireDate->startOfDay())) {
            return response()->json([
                'message' => 'Check-out date cannot be before your hire date.',
            ], 422);
        }

        // Calculate hours worked using full timestamps
        try {
            $dateString = $this->normalizeDateValue($attendance->date);
            $checkInTime = $attendance->check_in
                ? Carbon::parse($dateString . ' ' . $attendance->check_in, 'Asia/Manila')
                : null;

            if (!$checkInTime) {
                return response()->json([
                    'message' => 'Check-in time is missing for this attendance record.',
                ], 400);
            }

            // For cross-day checkouts the checkout is always after check-in,
            // but guard against any edge case.
            $diffInMinutes = $checkInTime->diffInMinutes($checkOutTime, false);

            if ($diffInMinutes < 0) {
                return response()->json([
                    'message' => 'Check-out time cannot be earlier than check-in time',
                ], 400);
            }
            
            // Convert to decimal hours
            $totalHours = $diffInMinutes / 60;
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error calculating hours: ' . $e->getMessage(),
            ], 400);
        }

        // Update attendance record with check-out
        $attendance->update([
            'check_out' => $checkOutTime->format('H:i:s'),
            'status' => 'present',
        ]);

        $positionLabel = strtolower(trim((string) ($user->position ?? $hrEmployee->position ?? '')));
        $isTrainer = $positionLabel !== ''
            && (str_contains($positionLabel, 'trainer') || str_contains($positionLabel, 'coach'));

        if (!$isTrainer) {
            $baseMinutes = 8 * 60;
            $totalBeyondEightHours = max(0, $diffInMinutes - $baseMinutes);

            // For cross-day checkouts, skip OT calculation (no schedule to compare against)
            $scheduleEnd = Carbon::parse($this->normalizeDateValue($attendance->date) . ' 16:00:00', 'Asia/Manila');
            $afterShiftStart = $checkInTime->greaterThan($scheduleEnd) ? $checkInTime : $scheduleEnd;
            // Only count after-shift minutes if checkout is on the same day as check-in
            $afterShiftMinutes = (!$isLateCheckout && $checkOutTime->greaterThan($afterShiftStart))
                ? $afterShiftStart->diffInMinutes($checkOutTime)
                : 0;

            // PH-style fixed schedule OT: must be beyond 8 worked hours and beyond 4:00 PM.
            $overtimeMinutes = min($totalBeyondEightHours, $afterShiftMinutes);

            if ($overtimeMinutes > 0) {
                HrOvertimeRequest::updateOrCreate(
                    ['attendance_id' => $attendance->id],
                    [
                        'training_center_id' => $trainingCenterId,
                        'employee_id' => $hrEmployee->id,
                        'overtime_minutes' => $overtimeMinutes,
                        'status' => 'pending',
                        'approved_by' => null,
                        'approved_at' => null,
                    ]
                );
            } else {
                HrOvertimeRequest::where('attendance_id', $attendance->id)->delete();
            }
        }

        $attendance->hours_worked = $this->calculateHoursWorked($attendance);
        $attendance->overtime_request = $attendance->overtimeRequest;

        return response()->json([
            'message' => 'Checked out successfully',
            'data' => $attendance
        ], 200);
    }

    /**
     * Get all attendance records for the logged-in employee
     */
    public function getMyAttendance(Request $request)
    {
        $user = $request->user();

        $trainingCenterId = $this->getTrainingCenterId($request);
        $hrEmployee = $this->getHrEmployeeForUser($user, $trainingCenterId);

        if (!$hrEmployee) {
            return response()->json([]);
        }

        $attendances = HrAttendance::where('employee_id', $hrEmployee->id)
            ->with('overtimeRequest')
            ->orderBy('date', 'desc')
            ->get();

        $attendances->each(function ($attendance) {
            $attendance->hours_worked = $this->calculateHoursWorked($attendance);
        });

        return response()->json($attendances);
    }

    /**
     * Get all attendance records for a training center (for HR/Owner)
     */
    public function getTrainingCenterAttendance(Request $request)
    {
        $user = $request->user();

        if (!$this->canViewTrainingCenterAttendance($user)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->resolveTrainingCenterId($user);

        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found'], 400);
        }

        $attendances = HrAttendance::where('training_center_id', $trainingCenterId)
            ->with(['employee', 'overtimeRequest'])
            ->orderBy('date', 'desc')
            ->get();

        $attendances->each(function ($attendance) {
            $attendance->hours_worked = $this->calculateHoursWorked($attendance);
        });

        return response()->json($attendances);
    }

    public function getOvertimeRequests(Request $request)
    {
        $user = $request->user();

        if (!$this->canViewOvertime($user)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json(['data' => []]);
        }

        $status = $request->query('status');
        $query = HrOvertimeRequest::where('training_center_id', $trainingCenterId)
            ->with(['employee', 'attendance'])
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        return response()->json(['data' => $query->get()]);
    }

    public function approveOvertime(Request $request, int $id)
    {
        $user = $request->user();

        if (!$this->canDecideOvertime($user)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);

        $overtime = HrOvertimeRequest::where('training_center_id', $trainingCenterId)
            ->where('id', $id)
            ->first();

        if (!$overtime) {
            return response()->json(['message' => 'Overtime request not found'], 404);
        }

        $overtime->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => Carbon::now(),
            'notes' => $request->input('notes'),
        ]);

        return response()->json(['data' => $overtime]);
    }

    public function rejectOvertime(Request $request, int $id)
    {
        $user = $request->user();

        if (!$this->canDecideOvertime($user)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);

        $overtime = HrOvertimeRequest::where('training_center_id', $trainingCenterId)
            ->where('id', $id)
            ->first();

        if (!$overtime) {
            return response()->json(['message' => 'Overtime request not found'], 404);
        }

        $overtime->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => Carbon::now(),
            'notes' => $request->input('notes'),
        ]);

        return response()->json(['data' => $overtime]);
    }

    /**
     * Get attendance records for payroll (HR/Owner) - with date range filtering
     */
    public function getPayrollAttendance(Request $request)
    {
        $user = $request->user();

        if (!$this->canViewTrainingCenterAttendance($user)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->resolveTrainingCenterId($user);

        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found'], 400);
        }

        // Validate request parameters
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->toDateString() : Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->toDateString() : Carbon::now()->endOfMonth()->toDateString();
        $userId = $request->input('user_id');

        $query = HrAttendance::where('training_center_id', $trainingCenterId)
            ->whereBetween('date', [$startDate, $endDate])
            ->with(['employee' => function ($query) {
                $query->select('id', 'name', 'email');
            }])
            ->orderBy('date', 'asc');

        // Filter by specific user if provided (map user -> all matching hr_employees by email)
        if ($userId) {
            $targetUser = User::select('id', 'email')->find($userId);

            if (!$targetUser || empty($targetUser->email)) {
                return response()->json([
                    'data' => [],
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                    ],
                    'total_records' => 0,
                ]);
            }

            $normalizedEmail = strtolower(trim($targetUser->email));
            $matchingHrEmployeeIds = HrEmployee::where('training_center_id', $trainingCenterId)
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->pluck('id');

            if ($matchingHrEmployeeIds->isEmpty()) {
                return response()->json([
                    'data' => [],
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                    ],
                    'total_records' => 0,
                ]);
            }

            $query->whereIn('employee_id', $matchingHrEmployeeIds);
        }

        $attendances = $query->get();

        $attendances->each(function ($attendance) {
            $attendance->hours_worked = $this->calculateHoursWorked($attendance);
        });

        return response()->json([
            'data' => $attendances,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'total_records' => count($attendances),
        ]);
    }

    /**
     * Get attendance summary for payroll (HR/Owner)
     * Shows total hours worked per employee for a date range
     */
    public function getPayrollSummary(Request $request)
    {
        $user = $request->user();

        if (!$user->canViewHR()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Get training center ID
        $trainingCenterId = $user->isOwner() 
            ? $user->trainingCenter?->id
            : $user->training_center_id;

        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found'], 400);
        }

        // Validate request parameters
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->toDateString() : Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->toDateString() : Carbon::now()->endOfMonth()->toDateString();

        $attendanceRows = HrAttendance::where('training_center_id', $trainingCenterId)
            ->whereBetween('date', [$startDate, $endDate])
            ->with(['employee' => function ($query) {
                $query->select('id', 'name', 'email');
            }])
            ->get();

        $summary = $attendanceRows
            ->groupBy(function ($row) {
                $email = strtolower(trim((string) ($row->employee?->email ?? '')));
                return $email !== '' ? $email : ('employee-id:' . $row->employee_id);
            })
            ->map(function ($rows) {
                $first = $rows->first();

                return [
                    'employee_id' => $first?->employee_id,
                    'employee' => [
                        'id' => $first?->employee?->id,
                        'name' => $first?->employee?->name,
                        'email' => $first?->employee?->email,
                    ],
                    'total_days' => $rows
                        ->pluck('date')
                        ->map(function ($date) {
                            return Carbon::parse($date)->toDateString();
                        })
                        ->unique()
                        ->count(),
                ];
            })
            ->values();

        return response()->json([
            'data' => $summary,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'total_employees' => $summary->count(),
        ]);
    }

    private function getTrainingCenterId(Request $request): ?int
    {
        return $this->resolveTrainingCenterId($request->user());
    }

    private function resolveTrainingCenterId(?User $user): ?int
    {
        if (!$user) {
            return null;
        }

        if ($user->isOwner()) {
            return $user->trainingCenter?->id
                ?? $user->training_center_id
                ?? $user->belongsToTrainingCenter?->id;
        }

        return $user->training_center_id
            ?? $user->belongsToTrainingCenter?->id
            ?? $user->trainingCenter?->id;
    }

    private function canViewTrainingCenterAttendance(User $user): bool
    {
        if ($user->canViewHR()) {
            return true;
        }

        if (
            $user->hasPermissionTo('attendance_view')
            || $user->hasPermissionTo('attendance_manage')
            || $user->hasPermissionTo('attendance_approve_reject')
            || $user->hasPermissionTo('attendance_full_access')
        ) {
            return true;
        }

        $createdByUserId = (int) ($user->created_by_user_id ?? 0);
        $role = strtolower((string) ($user->role ?? ''));

        return $createdByUserId > 0 && !in_array($role, ['admin', 'owner', 'member'], true);
    }

    private function canViewOvertime(User $user): bool
    {
        return $user->hasPermissionTo('payroll_view')
            || $user->hasPermissionTo('payroll_manage')
            || $user->hasPermissionTo('payroll_approve_reject')
            || $user->hasPermissionTo('payroll_full_access')
            || $user->hasPermissionTo('finance_payroll_view')
            || $user->hasPermissionTo('finance_payroll_manage')
            || $user->hasPermissionTo('finance_payroll_approve_reject')
            || $user->hasPermissionTo('finance_payroll_full_access');
    }

    private function canDecideOvertime(User $user): bool
    {
        return $user->hasPermissionTo('payroll_manage')
            || $user->hasPermissionTo('payroll_approve_reject')
            || $user->hasPermissionTo('payroll_full_access')
            || $user->hasPermissionTo('finance_payroll_manage')
            || $user->hasPermissionTo('finance_payroll_approve_reject')
            || $user->hasPermissionTo('finance_payroll_full_access');
    }

    private function getHrEmployeeForUser(User $user, ?int $trainingCenterId): ?HrEmployee
    {
        if (!$trainingCenterId) {
            return null;
        }

        $existing = HrEmployee::whereRaw('LOWER(email) = ?', [strtolower(trim((string) $user->email))])
            ->where('training_center_id', $trainingCenterId)
            ->orderBy('id')
            ->first();

        if ($existing) {
            return $existing;
        }

        if (!($user->isEmployee() || $user->isHR() || $user->isHRManager() || $user->isManager() || $user->isFinance())) {
            return null;
        }

        $name = trim(implode(' ', array_filter([
            $user->first_name,
            $user->middle_name,
            $user->last_name,
        ])));

        if ($name === '') {
            $name = $user->name ?: $user->email;
        }

        $hireDate = $this->getHireDate($user);

        return HrEmployee::create([
            'training_center_id' => $trainingCenterId,
            'name' => $name,
            'email' => $user->email,
            'phone' => $user->phone,
            'department' => $user->department ?: 'Human Resources',
            'position' => $user->position ?: ($user->isHRManager() ? 'Human Resources Manager' : ($user->isHR() ? 'Human Resources Staff' : 'Employee')),
            'salary' => $user->salary ?? 0,
            'hire_date' => $hireDate ? $hireDate->toDateString() : Carbon::today()->toDateString(),
            'status' => $user->status ?: 'active',
        ]);
    }

    private function calculateHoursWorked($attendance): float
    {
        if (empty($attendance->check_in) || empty($attendance->check_out)) {
            return 0;
        }

        try {
            $date = $this->normalizeDateValue($attendance->date ?? null);
            $checkIn = Carbon::parse($date . ' ' . $attendance->check_in);
            $checkOut = Carbon::parse($date . ' ' . $attendance->check_out);

            // Cross-day checkout: checkout time is earlier than check-in on the same date
            // so the employee actually checked out the next day.
            if ($checkOut->lessThan($checkIn)) {
                $checkOut->addDay();
            }

            return round($checkIn->diffInMinutes($checkOut) / 60, 2);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function normalizeDateValue($value): string
    {
        if ($value instanceof Carbon) {
            return $value->toDateString();
        }

        if (is_string($value) && $value !== '' && $value !== '0000-00-00') {
            try {
                return Carbon::parse($value)->toDateString();
            } catch (\Exception $e) {
                return Carbon::today()->toDateString();
            }
        }

        return Carbon::today()->toDateString();
    }

    private function isHrAttendance(HrAttendance $attendance): bool
    {
        static $roleCache = [];

        $email = $attendance->employee?->email;
        if (!$email) {
            return false;
        }

        if (!array_key_exists($email, $roleCache)) {
            $roleCache[$email] = User::where('email', $email)->value('role');
        }

        return $roleCache[$email] === 'hr';
    }

    private function getHireDate(User $user): ?Carbon
    {
        try {
            if (!empty($user->hire_date) && $user->hire_date !== '0000-00-00') {
                return Carbon::parse($user->hire_date);
            }
        } catch (\Exception $e) {
            // Invalid date format, continue to check HrEmployee
        }

        try {
            $hrEmployee = HrEmployee::whereRaw('LOWER(email) = ?', [strtolower(trim((string) $user->email))])
                ->when($user->training_center_id, function ($query) use ($user) {
                    $query->where('training_center_id', $user->training_center_id);
                })
                ->orderBy('id')
                ->first();
            if ($hrEmployee && $hrEmployee->hire_date && $hrEmployee->hire_date !== '0000-00-00') {
                return Carbon::parse($hrEmployee->hire_date);
            }
        } catch (\Exception $e) {
            // Invalid date format, return null
        }

        return null;
    }

    private function createAttendanceCheckoutReminderNotification(User $user, ?int $trainingCenterId, HrAttendance $attendance): void
    {
        $attendanceDate = $this->normalizeDateValue($attendance->date);
        $title = 'Checkout reminder';
        $message = sprintf(
            'You still have an open attendance from %s (day shift 8:00 AM - 4:00 PM). Please check out now.',
            Carbon::parse($attendanceDate)->format('F j, Y')
        );

        $existing = Notification::where('user_id', $user->id)
            ->where('type', 'attendance_checkout_reminder')
            ->where('is_read', false)
            ->where('message', $message)
            ->exists();

        if ($existing) {
            return;
        }

        Notification::create([
            'user_id' => $user->id,
            'training_center_id' => $trainingCenterId,
            'type' => 'attendance_checkout_reminder',
            'title' => $title,
            'message' => $message,
            'data' => [
                'attendance_id' => $attendance->id,
                'attendance_date' => $attendanceDate,
            ],
            'is_read' => false,
        ]);
    }

    private function isWithinHrSchedule(Carbon $dateTime): bool
    {
        $start = $dateTime->copy()->setTime(7, 55, 0);
        $end = $dateTime->copy()->setTime(16, 0, 0);

        return $dateTime->betweenIncluded($start, $end);
    }

    private function validateAttendanceLocation(Request $request, ?int $trainingCenterId): array
    {
        if (!$trainingCenterId) {
            return [false, 'Training center not found for this account.'];
        }

        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $center = TrainingCenter::query()
            ->select(['id', 'lat', 'lng'])
            ->find($trainingCenterId);

        if (!$center || $center->lat === null || $center->lng === null) {
            return [false, 'Training center location is not configured yet. Please ask your owner to pin the training center location first.'];
        }

        $distanceMeters = $this->calculateDistanceMeters(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            (float) $center->lat,
            (float) $center->lng
        );

        if ($distanceMeters > self::ATTENDANCE_RADIUS_METERS) {
            return [
                false,
                sprintf('You must be within %d meters of your training center to mark attendance. You are currently about %.0f meters away.', self::ATTENDANCE_RADIUS_METERS, $distanceMeters),
            ];
        }

        return [true, null];
    }

    private function calculateDistanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000;

        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) * sin($latDelta / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($lngDelta / 2) * sin($lngDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
