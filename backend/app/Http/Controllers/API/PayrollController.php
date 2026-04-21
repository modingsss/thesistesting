<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\HrPayroll;
use App\Models\HrEmployee;
use App\Models\HrLeaveConversion;
use App\Models\HrOvertimeRequest;
use App\Models\HrAttendance;
use App\Models\PayrollStatutoryRate;
use App\Models\User;
use App\Models\TrainerSession;
use App\Models\TrainerSessionAttendance;
use App\Models\TrainerSessionBooking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class PayrollController extends Controller
{
    private function getTrainingCenterId(Request $request): ?int
    {
        $user = $request->user();
        
        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }
        
        return $user->training_center_id;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            if (!$trainingCenterId) {
                return response()->json([], 200);
            }

            $payroll = $this->payrollScopedQuery($trainingCenterId)
                ->with('employee')
                ->orderBy('created_at', 'desc')
                ->when($request->filled('status'), function ($query) use ($request) {
                    $query->where('status', $request->input('status'));
                })
                ->get();

            return response()->json($payroll);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function periods(Request $request): JsonResponse
    {
        try {
            if (!$this->canManagePayrollOperations($request->user())) {
                return response()->json(['error' => 'Access denied.'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json(['periods' => []]);
            }

            $query = HrPayroll::query();
            if ($this->payrollHasTrainingCenterColumn()) {
                $query->where('training_center_id', $trainingCenterId);
            }

            $periods = $query
                ->whereNotNull('pay_period')
                ->orderBy('created_at', 'desc')
                ->get(['pay_period', 'created_at'])
                ->pluck('pay_period')
                ->unique()
                ->values();

            return response()->json(['periods' => $periods]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'pay_period' => 'required|string|max:50',
                'basic_salary' => 'required|numeric|min:0',
                'bonus' => 'nullable|numeric|min:0',
                'deductions' => 'nullable|numeric|min:0',
            ]);

            if ($this->payrollHasTrainingCenterColumn()) {
                $validated['training_center_id'] = $trainingCenterId;
            }
            $validated['bonus'] = $validated['bonus'] ?? 0;
            $validated['deductions'] = $validated['deductions'] ?? 0;
            $validated['net_pay'] = $validated['basic_salary'] + $validated['bonus'] - $validated['deductions'];
            $validated['status'] = 'pending';

            $payroll = HrPayroll::create($validated);

            return response()->json($payroll, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            $payroll = $this->payrollScopedQuery($trainingCenterId)->findOrFail($id);

            $validated = $request->validate([
                'status' => 'sometimes|in:pending,hr_approved,finance_approved,finance_rejected,owner_rejected,released',
                'bonus' => 'sometimes|numeric|min:0',
                'deductions' => 'sometimes|numeric|min:0',
            ]);

            if (isset($validated['bonus']) || isset($validated['deductions'])) {
                $bonus = $validated['bonus'] ?? $payroll->bonus;
                $deductions = $validated['deductions'] ?? $payroll->deductions;
                $validated['net_pay'] = $payroll->basic_salary + $bonus - $deductions;
            }

            $payroll->update($validated);

            return response()->json($payroll);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function approvalQueue(Request $request): JsonResponse
    {
        try {
            if (!$this->canAccessPayrollApprovalQueue($request->user())) {
                return response()->json(['error' => 'Access denied.'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json([]);
            }

            $rows = $this->payrollScopedQuery($trainingCenterId)
                ->with('employee')
                ->when($request->filled('status'), function ($query) use ($request) {
                    $statuses = array_filter(array_map('trim', explode(',', (string) $request->input('status'))));
                    if (!empty($statuses)) {
                        $query->whereIn('status', $statuses);
                    }
                })
                ->orderByDesc('updated_at')
                ->orderByDesc('created_at')
                ->get();

            return response()->json($rows);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function compute(Request $request): JsonResponse
    {
        try {
            if (!$this->canManagePayrollOperations($request->user())) {
                return response()->json(['error' => 'Access denied.'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $request->validate([
                'pay_period' => 'nullable|string|max:50',
                'pay_date' => 'nullable|date',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'employee_id' => 'nullable|exists:users,id',
            ]);

            [$startDate, $endDate, $payPeriodLabel] = $this->resolvePayrollPeriod($request);

            $attendancePeriodStart = $startDate->copy();
            $attendancePeriodEnd = $endDate->copy();

            $employeesQuery = User::where('training_center_id', $trainingCenterId)
                ->where(function ($query) {
                    $query->whereNull('role')
                        ->orWhereNotIn('role', ['owner', 'member', 'admin', 'trainer']);
                })
                ->select('id', 'first_name', 'last_name', 'email', 'salary', 'hire_date', 'role', 'position', 'department', 'training_center_id', 'created_at');

            if ($request->filled('employee_id')) {
                $employeesQuery->where('id', $request->input('employee_id'));
            }

            $employees = $employeesQuery->get();

            // Include HR employees without user accounts
            $hrEmployeesAll = HrEmployee::where('training_center_id', $trainingCenterId)->get();
            $hrEmployeesByEmail = $this->buildHrEmployeeBucketsByEmail($hrEmployeesAll);
            $hrEmployeesByName = $this->buildHrEmployeeBucketsByName($hrEmployeesAll);
            $userEmails = $employees->pluck('email')->filter()->map(fn ($email) => strtolower($email))->values();
            $userNames = $employees
                ->map(fn ($employee) => $this->normalizePersonName(trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''))))
                ->filter()
                ->values();
            $hrOnlyEmployees = $hrEmployeesByEmail->map(function ($bucket) {
                $primary = is_array($bucket) ? ($bucket['primary'] ?? null) : null;
                return $primary instanceof HrEmployee ? $primary : null;
            })->filter()->filter(function (HrEmployee $hrEmployee) use ($userEmails, $userNames) {
                $emailMissingFromUsers = !$userEmails->contains(strtolower($hrEmployee->email));
                $nameMissingFromUsers = !$userNames->contains($this->normalizePersonName($hrEmployee->name));
                return $emailMissingFromUsers && $nameMissingFromUsers;
            })->map(function (HrEmployee $hrEmployee) {
                return (object) [
                    'id' => null,
                    'first_name' => $hrEmployee->name,
                    'last_name' => '',
                    'email' => $hrEmployee->email,
                    'salary' => $hrEmployee->salary,
                    'hire_date' => $hrEmployee->hire_date,
                    'role' => 'hr',
                    'position' => $hrEmployee->position,
                    'department' => $hrEmployee->department,
                ];
            });

            if ($hrOnlyEmployees->isNotEmpty()) {
                $employees = $employees->concat($hrOnlyEmployees)->values();
            }

            Log::info('Payroll compute HR debug', [
                'training_center_id' => $trainingCenterId,
                'users_count' => $employeesQuery->count(),
                'hr_employees_total' => $hrEmployeesAll->count(),
                'hr_only_count' => $hrOnlyEmployees->count(),
                'employees_total' => $employees->count(),
            ]);

            if ($employees->isEmpty()) {
                return response()->json([
                    'period' => [
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'label' => $payPeriodLabel,
                    ],
                    'employees' => [],
                ]);
            }

            $employeeUserIds = $employees->pluck('id')->filter()->values();
            $sessions = $employeeUserIds->isEmpty()
                ? collect()
                : TrainerSession::where('training_center_id', $trainingCenterId)
                    ->whereIn('trainer_id', $employeeUserIds)
                    ->whereBetween('start_at', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()])
                    ->with('attendance')
                    ->get()
                    ->groupBy('trainer_id');

            $hrEmployeeIds = $hrEmployeesAll->pluck('id')->filter()->values();
            $attendance = $hrEmployeeIds->isEmpty()
                ? collect()
                : HrAttendance::whereBetween('date', [$attendancePeriodStart->toDateString(), $attendancePeriodEnd->toDateString()])
                    ->whereIn('employee_id', $hrEmployeeIds)
                    ->get()
                    ->groupBy('employee_id');

            $overtimeRequests = $hrEmployeeIds->isEmpty()
                ? collect()
                : HrOvertimeRequest::where('training_center_id', $trainingCenterId)
                    ->whereIn('employee_id', $hrEmployeeIds)
                    ->where('status', 'approved')
                    ->whereHas('attendance', function ($query) use ($startDate, $endDate) {
                        $query->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()]);
                    })
                    ->get()
                    ->groupBy('employee_id');

            $holidayMap = $this->buildHolidayMap($trainingCenterId, $startDate, $endDate);

            $existingPayroll = $this->payrollScopedQuery($trainingCenterId)
                ->where('pay_period', $payPeriodLabel)
                ->get()
                ->keyBy('employee_id');

            $results = $employees->map(function ($employee) use ($attendance, $sessions, $overtimeRequests, $holidayMap, $startDate, $endDate, $hrEmployeesByEmail, $hrEmployeesByName, $existingPayroll, $payPeriodLabel, $attendancePeriodStart, $attendancePeriodEnd, $trainingCenterId) {
                $emailKey = $this->normalizeEmail($employee->email ?? null);
                $nameKey = $this->normalizePersonName(trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')));
                $bucketByEmail = $emailKey ? $hrEmployeesByEmail->get($emailKey) : null;
                $bucketByName = $nameKey ? $hrEmployeesByName->get($nameKey) : null;

                // For user accounts, prioritize strict email matching to avoid inheriting
                // attendance from a different HR profile with the same name.
                if (!empty($employee->id)) {
                    $bucketCandidates = $bucketByEmail
                        ? collect([$bucketByEmail])
                        : collect();
                } else {
                    $bucketCandidates = collect([$bucketByEmail, $bucketByName])->filter();
                }
                $hrEmployeeIdsForPerson = $bucketCandidates
                    ->flatMap(fn ($bucket) => collect($bucket['ids'] ?? []))
                    ->filter()
                    ->unique()
                    ->values();

                $hasAttendanceProfile = $hrEmployeeIdsForPerson->isNotEmpty();

                $hrEmployee = $bucketCandidates
                    ->map(fn ($bucket) => $bucket['primary'] ?? null)
                    ->filter()
                    ->sortByDesc(fn ($candidate) => (is_object($candidate) && isset($candidate->salary) && (float) $candidate->salary > 0) ? 1 : 0)
                    ->first();

                if ($hrEmployee) {
                    Log::info('Payroll HR attendance debug', [
                        'hr_employee_id' => $hrEmployee->id,
                        'email' => $hrEmployee->email,
                        'attendance_records' => $hrEmployeeIdsForPerson
                            ->sum(fn ($id) => $attendance->get($id, collect())->count()),
                    ]);
                }
                $monthlySalary = (float) ($employee->salary ?? 0);
                if ($monthlySalary <= 0 && $hrEmployee && $hrEmployee->salary) {
                    $monthlySalary = (float) $hrEmployee->salary;
                }
                $dailyRate = $monthlySalary / 26;
                $hourlyRate = $dailyRate / 8;
                $perMinuteRate = $hourlyRate / 60;

                $positionLabel = strtolower(trim($employee->position ?? $hrEmployee?->position ?? ''));
                $isTrainerPosition = $positionLabel !== ''
                    && (str_contains($positionLabel, 'trainer') || str_contains($positionLabel, 'coach'));
                $isHrPosition = $positionLabel !== ''
                    && (str_contains($positionLabel, 'hr') || str_contains($positionLabel, 'human resource'));

                $hrEmployeeId = $hrEmployee?->id;
                $payrollStatus = $this->resolvePayrollStatusForEmployeeIds($hrEmployeeIdsForPerson, $existingPayroll);

                $employeeStart = $this->resolveEmployeeHireDate($employee, $hrEmployee);
                $periodStart = $employeeStart && $employeeStart->greaterThan($startDate)
                    ? $employeeStart->copy()
                    : $startDate->copy();

                $attendanceStart = $employeeStart && $employeeStart->greaterThan($attendancePeriodStart)
                    ? $employeeStart->copy()
                    : $attendancePeriodStart->copy();

                if ($periodStart->greaterThan($endDate) && in_array($employee->role, ['hr', 'manager'], true)) {
                    return $this->buildPayrollRow($employee, $monthlySalary, $dailyRate, $hourlyRate, $perMinuteRate, $periodStart, $endDate, 0, 0, 0, 0);
                }

                $workingDatesMonth = $hasAttendanceProfile
                    ? $this->getWorkingDates($attendanceStart, $attendancePeriodEnd)
                    : [];
                $workingDatesPay = $hasAttendanceProfile
                    ? $this->getWorkingDates($periodStart, $endDate)
                    : [];

                $trainerSessions = collect($sessions->get($employee->id, []));
                $isHrRole = in_array($employee->role, ['hr', 'manager'], true);
                $isTrainer = $isTrainerPosition;

                // Trainer payroll will use separate business rules in a dedicated flow.
                if ($isTrainer) {
                    return null;
                }

                $presentDays = 0;
                $absentDays = 0;
                $payPresentDays = 0;
                $absentDaysPay = 0;
                $lateMinutes = 0;
                $workedMinutesPay = 0.0;

                $attendanceRecords = $hrEmployeeIdsForPerson->isEmpty()
                    ? collect()
                    : $hrEmployeeIdsForPerson->flatMap(function ($id) use ($attendance) {
                        return collect($attendance->get($id, []));
                    });

                $attendanceRecordsByDatePay = $this->buildAttendanceRecordsMap($attendanceRecords, $periodStart, $endDate);
                $attendanceRecordsByDateMonth = $this->buildAttendanceRecordsMap($attendanceRecords, $attendanceStart, $attendancePeriodEnd);

                $workingDatesMonthEffective = $workingDatesMonth;
                if ($attendanceRecordsByDateMonth->isNotEmpty()) {
                    $workingDatesMonthEffective = array_values(array_unique(array_merge(
                        $workingDatesMonth,
                        $attendanceRecordsByDateMonth->keys()->all()
                    )));
                }

                $workingDatesPayEffective = $workingDatesPay;
                if ($attendanceRecordsByDatePay->isNotEmpty()) {
                    $workingDatesPayEffective = array_values(array_unique(array_merge(
                        $workingDatesPay,
                        $attendanceRecordsByDatePay->keys()->all()
                    )));
                }

                foreach ($workingDatesMonthEffective as $date) {
                    $recordsForDate = $attendanceRecordsByDateMonth->get($date, collect());
                    $hasCheckIn = $recordsForDate->contains(fn ($record) => !empty($record->check_in));
                    if ($hasCheckIn) {
                        $presentDays++;
                    } else {
                        $absentDays++;
                    }
                }

                foreach ($workingDatesPayEffective as $date) {
                    $recordsForDate = $attendanceRecordsByDatePay->get($date, collect());
                    $hasCheckIn = $recordsForDate->contains(fn ($record) => !empty($record->check_in));
                    if (!$hasCheckIn) {
                        $absentDaysPay++;
                        continue;
                    }

                    $payPresentDays++;
                    $lateMinutes += $this->calculateHrLateMinutes($recordsForDate, $date);

                    $paidMinutesForDate = $this->calculateScheduledWorkedMinutesForDate($recordsForDate, $date);
                    if ($paidMinutesForDate <= 0) {
                        continue;
                    }

                    $holidayType = $holidayMap[$date] ?? null;
                    $isRestDay = Carbon::parse($date)->dayOfWeek === Carbon::SUNDAY;
                    $multiplier = $this->holidayMultiplier($holidayType, $isRestDay);
                    $workedMinutesPay += ($paidMinutesForDate * $multiplier);
                }

                // For non-trainers, payroll is based on worked minutes inside PH schedule 8:00-16:00.
                $grossEarnings = $workedMinutesPay * $perMinuteRate;
                $absenceDeductions = 0;
                $lateDeductions = $perMinuteRate * $lateMinutes;
                $totalDeductions = $lateDeductions;
                $netPay = $grossEarnings - $totalDeductions;

                $approvedOvertimeMinutes = 0;
                if ($hrEmployeeIdsForPerson->isNotEmpty()) {
                    $approvedOvertimeMinutes = $hrEmployeeIdsForPerson
                        ->flatMap(function ($id) use ($overtimeRequests) {
                            return collect($overtimeRequests->get($id, []));
                        })
                        ->sum('overtime_minutes');
                }
                $overtimeRateMultiplier = 1.25;
                $overtimePay = $approvedOvertimeMinutes > 0
                    ? ($approvedOvertimeMinutes / 60) * $hourlyRate * $overtimeRateMultiplier
                    : 0;

                if ($overtimePay > 0) {
                    $grossEarnings += $overtimePay;
                    $netPay += $overtimePay;
                }

                // Approved leave conversions not yet paid out are included as Other Compensation
                $leaveConversionPay = 0.0;
                $pendingConversionIds = [];
                if ($hrEmployeeId) {
                    $pendingConversions = HrLeaveConversion::where('employee_id', $hrEmployeeId)
                        ->where('status', 'approved')
                        ->whereNull('paid_in_payroll_id')
                        ->get();
                    $leaveConversionPay = (float) $pendingConversions->sum('total_amount');
                    $pendingConversionIds = $pendingConversions->pluck('id')->toArray();
                }
                if ($leaveConversionPay > 0) {
                    $grossEarnings += $leaveConversionPay;
                }

                // Per BIR Revenue Regulations, withholding tax is based on actual compensation
                // PAID (gross net of late/undertime penalties) minus mandatory contributions.
                // SSS/PhilHealth/Pag-IBIG are fixed monthly amounts based on declared salary
                // regardless of absences or tardiness (per SSS, PhilHealth, HDMF circulars).
                $statutoryDeductions = $this->calculatePhilippineStatutoryDeductions(
                    $monthlySalary,
                    max(0, $grossEarnings - $lateDeductions),
                    $payPeriodLabel
                );

                $totalDeductions = $lateDeductions + $statutoryDeductions['total'];
                $netPay = max(0, $grossEarnings - $totalDeductions);
                $basicEarnings = max(0, $grossEarnings - $overtimePay - $leaveConversionPay);

                return [
                    'employee_id' => $employee->id ?? $hrEmployeeId,
                    'hr_employee_id' => $hrEmployeeId,
                    'employee_name' => trim($employee->first_name . ' ' . $employee->last_name),
                    'salary' => round($monthlySalary, 2),
                    'position' => $employee->position ?? $hrEmployee?->position,
                    'department' => $employee->department ?? $hrEmployee?->department,
                    'hire_date' => $employee->hire_date,
                    'rates' => [
                        'monthly' => round($monthlySalary, 2),
                        'daily' => round($dailyRate, 2),
                        'hourly' => round($hourlyRate, 2),
                        'per_minute' => round($perMinuteRate, 4),
                    ],
                    'period' => [
                        'start_date' => $periodStart->toDateString(),
                        'end_date' => $endDate->toDateString(),
                    ],
                    'days' => [
                        'working_days' => count($workingDatesPay),
                        'present_days' => $payPresentDays,
                        'absent_days' => $absentDaysPay,
                    ],
                    'late_minutes' => round($lateMinutes, 2),
                    'earnings' => [
                        'basic' => round($basicEarnings, 2),
                        'gross' => round($grossEarnings, 2),
                        'overtime' => round($overtimePay, 2),
                        'leave_conversion' => round($leaveConversionPay, 2),
                        'net' => round($netPay, 2),
                    ],
                    'deductions' => [
                        'absence' => round($absenceDeductions, 2),
                        'late_undertime' => round($lateDeductions, 2),
                        'sss' => round($statutoryDeductions['sss'], 2),
                        'philhealth' => round($statutoryDeductions['philhealth'], 2),
                        'pagibig' => round($statutoryDeductions['pagibig'], 2),
                        'withholding_tax' => round($statutoryDeductions['withholding_tax'], 2),
                        'statutory_total' => round($statutoryDeductions['total'], 2),
                        'total' => round($totalDeductions, 2),
                    ],
                    'deduction_basis' => $statutoryDeductions['basis'],
                    'overtime' => [
                        'approved_minutes' => $approvedOvertimeMinutes,
                    ],
                    'basic_salary' => round($basicEarnings, 2),
                    'gross_pay' => round($grossEarnings, 2),
                    'overtime_pay' => round($overtimePay, 2),
                    'leave_conversion_pay' => round($leaveConversionPay, 2),
                    'pending_conversion_ids' => $pendingConversionIds,
                    'late_undertime_deduction' => round($lateDeductions, 2),
                    'sss' => round($statutoryDeductions['sss'], 2),
                    'philhealth' => round($statutoryDeductions['philhealth'], 2),
                    'pagibig' => round($statutoryDeductions['pagibig'], 2),
                    'withholding_tax' => round($statutoryDeductions['withholding_tax'], 2),
                    'statutory_total' => round($statutoryDeductions['total'], 2),
                    'booking_metrics' => null,
                    'pay_period' => $payPeriodLabel,
                    'status' => $payrollStatus,
                ];
            })->filter()->values();

            return response()->json([
                'period' => [
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'label' => $payPeriodLabel,
                ],
                'attendance_period' => [
                    'start_date' => $attendancePeriodStart->toDateString(),
                    'end_date' => $attendancePeriodEnd->toDateString(),
                    'label' => $payPeriodLabel,
                ],
                'employees' => $results,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function approve(Request $request): JsonResponse
    {
        try {
            if (!$this->canManagePayrollOperations($request->user())) {
                return response()->json(['error' => 'Access denied.'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'pay_period' => 'required|string|max:50',
                'basic_salary' => 'required|numeric|min:0',
                'gross_pay' => 'required|numeric|min:0',
                'overtime_pay' => 'nullable|numeric|min:0',
                'leave_conversion_pay' => 'nullable|numeric|min:0',
                'pending_conversion_ids' => 'nullable|array',
                'pending_conversion_ids.*' => 'integer',
                'late_undertime_deduction' => 'nullable|numeric|min:0',
                'sss' => 'nullable|numeric|min:0',
                'philhealth' => 'nullable|numeric|min:0',
                'pagibig' => 'nullable|numeric|min:0',
                'withholding_tax' => 'nullable|numeric|min:0',
                'statutory_total' => 'nullable|numeric|min:0',
                'deductions' => 'nullable|numeric|min:0',
                'net_pay' => 'nullable|numeric|min:0',
            ]);

            $hrEmployee = HrEmployee::where('id', $validated['employee_id'])
                ->where('training_center_id', $trainingCenterId)
                ->first();

            if (!$hrEmployee) {
                return response()->json(['error' => 'Employee not found for this training center'], 404);
            }

            $grossPay = (float) $validated['gross_pay'];
            $lateUndertimeDeduction = (float) ($validated['late_undertime_deduction'] ?? 0);
            $monthlySalary = (float) ($hrEmployee->salary ?? 0);
            // Withholding tax base = actual compensation paid (gross minus late/undertime penalties).
            // SSS/PhilHealth/Pag-IBIG use monthly salary credit internally, unaffected by late deductions.
            $statutoryDeductions = $this->calculatePhilippineStatutoryDeductions(
                $monthlySalary,
                max(0, $grossPay - $lateUndertimeDeduction),
                $validated['pay_period']
            );
            $totalDeductions = $lateUndertimeDeduction + (float) $statutoryDeductions['total'];
            $netPay = max(0, $grossPay - $totalDeductions);

            $lookup = [
                'employee_id' => $validated['employee_id'],
                'pay_period' => $validated['pay_period'],
            ];

            if ($this->payrollHasTrainingCenterColumn()) {
                $lookup['training_center_id'] = $trainingCenterId;
            }

            $payroll = HrPayroll::updateOrCreate(
                $lookup,
                [
                    'basic_salary' => $validated['basic_salary'],
                    'gross_pay' => $grossPay,
                    'overtime_pay' => $validated['overtime_pay'] ?? 0,
                    'leave_conversion_pay' => $validated['leave_conversion_pay'] ?? 0,
                    'late_undertime_deduction' => $lateUndertimeDeduction,
                    'sss' => $statutoryDeductions['sss'],
                    'philhealth' => $statutoryDeductions['philhealth'],
                    'pagibig' => $statutoryDeductions['pagibig'],
                    'withholding_tax' => $statutoryDeductions['withholding_tax'],
                    'statutory_total' => $statutoryDeductions['total'],
                    'bonus' => 0,
                    'deductions' => $totalDeductions,
                    'net_pay' => $netPay,
                    'status' => 'hr_approved',
                    'hr_approved_by' => $request->user()->id,
                    'hr_approved_at' => now(),
                ]
            );

            // Mark approved leave conversions as included in this payroll
            if (!empty($validated['pending_conversion_ids'])) {
                HrLeaveConversion::whereIn('id', $validated['pending_conversion_ids'])
                    ->whereNull('paid_in_payroll_id')
                    ->update(['paid_in_payroll_id' => $payroll->id]);
            }

            return response()->json($payroll);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function release(Request $request): JsonResponse
    {
        try {
            $request->merge(['decision' => 'approve']);
            return $this->financeReview($request);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function financeReview(Request $request): JsonResponse
    {
        try {
            if (!$this->canFinanceReviewPayroll($request->user())) {
                return response()->json(['error' => 'Only Finance can review payroll for owner approval'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'pay_period' => 'required|string|max:50',
                'decision' => 'required|in:approve,reject',
            ]);

            $payroll = $this->payrollScopedQuery($trainingCenterId)
                ->where('employee_id', $validated['employee_id'])
                ->where('pay_period', $validated['pay_period'])
                ->first();

            if (!$payroll) {
                return response()->json(['error' => 'Payroll record not found.'], 404);
            }

            if ($payroll->status !== 'hr_approved') {
                return response()->json(['error' => 'Payroll must be Employee Management-approved before finance review.'], 422);
            }

            if ($validated['decision'] === 'approve') {
                $payroll->update([
                    'status' => 'finance_approved',
                    'finance_approved_by' => $request->user()->id,
                    'finance_approved_at' => now(),
                    'owner_approved_by' => null,
                    'owner_approved_at' => null,
                    'released_at' => null,
                ]);

                return response()->json([
                    'message' => 'Payroll approved by Finance and forwarded to Owner for final decision.',
                    'payroll' => $payroll->fresh('employee'),
                ]);
            }

            $payroll->update([
                'status' => 'finance_rejected',
                'finance_approved_by' => null,
                'finance_approved_at' => null,
                'owner_approved_by' => null,
                'owner_approved_at' => null,
                'released_at' => null,
            ]);

            return response()->json([
                'message' => 'Payroll rejected by Finance.',
                'payroll' => $payroll->fresh('employee'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function releaseAll(Request $request): JsonResponse
    {
        try {
            if (!$this->canFinanceReviewPayroll($request->user())) {
                return response()->json(['error' => 'Only Finance can forward payroll to Owner approval'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $validated = $request->validate([
                'pay_period' => 'nullable|string|max:50',
            ]);

            $releaseQuery = $this->payrollScopedQuery($trainingCenterId)
                ->where('status', 'hr_approved');

            if (!empty($validated['pay_period'])) {
                $releaseQuery->where('pay_period', $validated['pay_period']);
            }

            $releasedCount = (clone $releaseQuery)->count();
            $releasedAmount = (clone $releaseQuery)->sum('net_pay');

            if ($releasedCount === 0) {
                return response()->json([
                    'message' => 'No HR-approved payroll records found for release.',
                    'released_count' => 0,
                    'released_amount' => 0,
                    'pay_period' => $validated['pay_period'] ?? null,
                ]);
            }

            $reviewedAt = now();

            $releaseQuery->update([
                'status' => 'finance_approved',
                'finance_approved_by' => $request->user()->id,
                'finance_approved_at' => $reviewedAt,
                'owner_approved_by' => null,
                'owner_approved_at' => null,
                'released_at' => null,
            ]);

            return response()->json([
                'message' => 'Payroll forwarded to Owner for final approval.',
                'released_count' => $releasedCount,
                'released_amount' => round((float) $releasedAmount, 2),
                'pay_period' => $validated['pay_period'] ?? null,
                'released_at' => $reviewedAt->toDateTimeString(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function ownerReview(Request $request): JsonResponse
    {
        try {
            if (!$request->user()?->isOwner()) {
                return response()->json(['error' => 'Only the Owner can give final payroll approval'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'pay_period' => 'required|string|max:50',
                'decision' => 'required|in:approve,reject',
            ]);

            $payroll = $this->payrollScopedQuery($trainingCenterId)
                ->where('employee_id', $validated['employee_id'])
                ->where('pay_period', $validated['pay_period'])
                ->first();

            if (!$payroll) {
                return response()->json(['error' => 'Payroll record not found.'], 404);
            }

            if ($payroll->status !== 'finance_approved') {
                return response()->json(['error' => 'Payroll must be Finance-approved before Owner review.'], 422);
            }

            if ($validated['decision'] === 'approve') {
                $approvedAt = now();
                $payroll->update([
                    'status' => 'released',
                    'owner_approved_by' => $request->user()->id,
                    'owner_approved_at' => $approvedAt,
                    'released_at' => $approvedAt,
                ]);

                return response()->json([
                    'message' => 'Payroll fully approved and released.',
                    'payroll' => $payroll->fresh('employee'),
                ]);
            }

            $payroll->update([
                'status' => 'owner_rejected',
                'owner_approved_by' => null,
                'owner_approved_at' => null,
                'released_at' => null,
            ]);

            return response()->json([
                'message' => 'Payroll rejected by Owner.',
                'payroll' => $payroll->fresh('employee'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function myReleased(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            if ($user?->isOwner()) {
                return response()->json(['error' => 'Owners cannot view My Payslips.'], 403);
            }

            // My Payslips is intended for staff accounts created by owner/authorized accounts.
            if (!$user || !$user->created_by_user_id) {
                return response()->json(['error' => 'My Payslips is only available for training center staff accounts.'], 403);
            }

            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json([]);
            }

            $email = $this->normalizeEmail($user?->email);
            if (!$email) {
                return response()->json([]);
            }

            $employeeIds = HrEmployee::query()
                ->where('training_center_id', $trainingCenterId)
                ->whereRaw('LOWER(email) = ?', [$email])
                ->pluck('id')
                ->filter()
                ->values();

            if ($employeeIds->isEmpty()) {
                return response()->json([]);
            }

            $payroll = $this->payrollScopedQuery($trainingCenterId)
                ->with('employee')
                ->whereIn('employee_id', $employeeIds)
                ->where('status', 'released')
                ->orderByDesc('released_at')
                ->orderByDesc('created_at')
                ->get();

            return response()->json($payroll);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function resolvePayrollPeriod(Request $request): array
    {
        if ($request->filled('pay_period')) {
            $label = trim((string) $request->input('pay_period'));

            if (preg_match('/^(\d{4})-(\d{2}) \((26-10|11-25)\)$/', $label, $matches)) {
                $year = (int) $matches[1];
                $month = (int) $matches[2];
                $range = $matches[3];

                if ($range === '26-10') {
                    $end = Carbon::createFromDate($year, $month, 10)->startOfDay();
                    $start = $end->copy()->subMonthNoOverflow()->setDay(26)->startOfDay();
                    return [$start, $end, $label];
                }

                $start = Carbon::createFromDate($year, $month, 11)->startOfDay();
                $end = Carbon::createFromDate($year, $month, 25)->startOfDay();
                return [$start, $end, $label];
            }

            if (preg_match('/^(\d{4}-\d{2}-\d{2}) to (\d{4}-\d{2}-\d{2})$/', $label, $matches)) {
                $start = Carbon::parse($matches[1])->startOfDay();
                $end = Carbon::parse($matches[2])->startOfDay();
                return [$start, $end, $label];
            }

            throw new \InvalidArgumentException('Invalid pay period format.');
        }

        if ($request->filled('pay_date')) {
            $payDate = Carbon::parse($request->input('pay_date'));
            $day = (int) $payDate->day;

            if ($day === 10) {
                $start = $payDate->copy()->subMonthNoOverflow()->setDay(26)->startOfDay();
                $end = $payDate->copy()->setDay(10)->startOfDay();
                return [$start, $end, $payDate->format('Y-m') . ' (26-10)'];
            }

            if ($day === 25) {
                $start = $payDate->copy()->setDay(11)->startOfDay();
                $end = $payDate->copy()->setDay(25)->startOfDay();
                return [$start, $end, $payDate->format('Y-m') . ' (11-25)'];
            }

            throw new \InvalidArgumentException('Pay date must be the 10th or 25th of the month.');
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->input('start_date'));
            $end = Carbon::parse($request->input('end_date'));
            return [$start, $end, $start->toDateString() . ' to ' . $end->toDateString()];
        }

        $today = Carbon::now('Asia/Manila')->startOfDay();
        $day = (int) $today->day;

        if ($day >= 26) {
            $start = $today->copy()->setDay(26)->startOfDay();
            $end = $today->copy()->addMonthNoOverflow()->setDay(10)->startOfDay();
            return [$start, $end, $start->format('Y-m') . ' (26-10)'];
        }

        if ($day >= 11) {
            $start = $today->copy()->setDay(11)->startOfDay();
            $end = $today->copy()->setDay(25)->startOfDay();
            return [$start, $end, $today->format('Y-m') . ' (11-25)'];
        }

        $prev = $today->copy()->subMonthNoOverflow();
        $start = $prev->copy()->setDay(26)->startOfDay();
        $end = $today->copy()->setDay(10)->startOfDay();
        return [$start, $end, $prev->format('Y-m') . ' (26-10)'];
    }

    private function getWorkingDates(Carbon $start, Carbon $end): array
    {
        $dates = [];
        $cursor = $start->copy()->startOfDay();
        $endDate = $end->copy()->startOfDay();

        while ($cursor->lessThanOrEqualTo($endDate)) {
            if ($cursor->dayOfWeek !== Carbon::SUNDAY) {
                $dates[] = $cursor->toDateString();
            }
            $cursor->addDay();
        }

        return $dates;
    }

    private function buildHolidayMap(?int $trainingCenterId, Carbon $start, Carbon $end): array
    {
        $query = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()]);
        if ($trainingCenterId) {
            $query->where(function ($builder) use ($trainingCenterId) {
                $builder->whereNull('training_center_id')
                    ->orWhere('training_center_id', $trainingCenterId);
            });
        } else {
            $query->whereNull('training_center_id');
        }

        $holidayMap = [];
        foreach ($query->get() as $holiday) {
            $dateKey = $holiday->date instanceof Carbon
                ? $holiday->date->toDateString()
                : Carbon::parse($holiday->date)->toDateString();

            if (!array_key_exists($dateKey, $holidayMap)) {
                $holidayMap[$dateKey] = $holiday->type;
                continue;
            }

            if ($trainingCenterId && $holiday->training_center_id === $trainingCenterId) {
                $holidayMap[$dateKey] = $holiday->type;
            }
        }

        return $holidayMap;
    }

    private function calculateHolidayPay(array $presentDates, float $dailyRate, array $holidayMap): float
    {
        $total = 0.0;

        foreach ($presentDates as $date) {
            $dateKey = Carbon::parse($date)->toDateString();
            $holidayType = $holidayMap[$dateKey] ?? null;
            $isRestDay = Carbon::parse($dateKey)->dayOfWeek === Carbon::SUNDAY;
            $multiplier = $this->holidayMultiplier($holidayType, $isRestDay);
            $total += $dailyRate * $multiplier;
        }

        return $total;
    }

    private function holidayMultiplier(?string $holidayType, bool $isRestDay): float
    {
        if ($holidayType === 'regular') {
            return $isRestDay ? 2.6 : 2.0;
        }

        if ($holidayType === 'special') {
            return $isRestDay ? 1.5 : 1.3;
        }

        return 1.0;
    }

    private function buildAttendanceMinutesMap($records, Carbon $start, Carbon $end)
    {
        return $records
            ->filter(function ($record) use ($start, $end) {
                $date = Carbon::parse($record->date)->startOfDay();
                return $date->greaterThanOrEqualTo($start) && $date->lessThanOrEqualTo($end);
            })
            ->groupBy(function ($record) {
                return Carbon::parse($record->date)->toDateString();
            })
            ->map(function ($recordsForDate) {
                $totalMinutes = 0;
                foreach ($recordsForDate as $record) {
                    $totalMinutes += $this->getAttendanceMinutes($record);
                }
                return $totalMinutes;
            });
    }

    private function buildAttendanceRecordsMap($records, Carbon $start, Carbon $end)
    {
        return $records
            ->filter(function ($record) use ($start, $end) {
                $date = Carbon::parse($record->date)->startOfDay();
                return $date->greaterThanOrEqualTo($start) && $date->lessThanOrEqualTo($end);
            })
            ->groupBy(function ($record) {
                return Carbon::parse($record->date)->toDateString();
            });
    }

    private function buildScheduledMinutesMap($sessions, Carbon $start, Carbon $end)
    {
        return collect($sessions)
            ->filter(function ($session) use ($start, $end) {
                $date = Carbon::parse($session->start_at)->startOfDay();
                return $date->greaterThanOrEqualTo($start) && $date->lessThanOrEqualTo($end)
                    && $session->status !== 'cancelled';
            })
            ->groupBy(function ($session) {
                return Carbon::parse($session->start_at)->toDateString();
            })
            ->map(function ($sessionsForDate) {
                $totalMinutes = 0;
                foreach ($sessionsForDate as $session) {
                    $startAt = Carbon::parse($session->start_at);
                    $endAt = Carbon::parse($session->end_at);
                    $totalMinutes += max(0, $startAt->diffInMinutes($endAt));
                }
                return $totalMinutes;
            });
    }

    private function buildSessionAttendanceMinutesMap($sessions, Carbon $start, Carbon $end)
    {
        return collect($sessions)
            ->filter(function ($session) use ($start, $end) {
                $date = Carbon::parse($session->start_at)->startOfDay();
                return $date->greaterThanOrEqualTo($start) && $date->lessThanOrEqualTo($end)
                    && $session->status !== 'cancelled';
            })
            ->groupBy(function ($session) {
                return Carbon::parse($session->start_at)->toDateString();
            })
            ->map(function ($sessionsForDate) {
                $totalMinutes = 0;
                foreach ($sessionsForDate as $session) {
                    $attendance = $session->attendance ?? collect();
                    foreach ($attendance as $record) {
                        if ($record->minutes_worked !== null) {
                            $totalMinutes += (float) $record->minutes_worked;
                            continue;
                        }

                        if ($record->check_in && $record->check_out) {
                            $checkIn = Carbon::parse($record->check_in);
                            $checkOut = Carbon::parse($record->check_out);
                            $totalMinutes += max(0, $checkIn->diffInMinutes($checkOut));
                            continue;
                        }

                        if ($record->check_in && !$record->check_out) {
                            $startAt = Carbon::parse($session->start_at);
                            $endAt = Carbon::parse($session->end_at);
                            $totalMinutes += max(0, $startAt->diffInMinutes($endAt));
                        }
                    }
                }
                return $totalMinutes;
            });
    }

    private function calculateHrLateMinutes($recordsForDate, string $date): float
    {
        if ($recordsForDate->isEmpty()) {
            return 0;
        }

        $checkIns = $recordsForDate->pluck('check_in')->filter();
        $checkOuts = $recordsForDate->pluck('check_out')->filter();

        if ($checkIns->isEmpty() || $checkOuts->isEmpty()) {
            return 0;
        }

        $earliestCheckIn = $checkIns->map(fn ($time) => Carbon::parse($date . ' ' . $time, 'Asia/Manila'))->sort()->first();
        $latestCheckOut = $checkOuts->map(fn ($time) => Carbon::parse($date . ' ' . $time, 'Asia/Manila'))->sortDesc()->first();

        if (!$earliestCheckIn || !$latestCheckOut) {
            return 0;
        }

        $expectedStart = Carbon::parse($date . ' 08:00', 'Asia/Manila');
        $expectedEnd = Carbon::parse($date . ' 16:00', 'Asia/Manila');

        $lateArrival = $earliestCheckIn->greaterThan($expectedStart)
            ? $expectedStart->diffInMinutes($earliestCheckIn)
            : 0;

        $undertime = $latestCheckOut->lessThan($expectedEnd)
            ? $latestCheckOut->diffInMinutes($expectedEnd)
            : 0;

        return min(480, $lateArrival + $undertime);
    }

    private function getAttendanceMinutes($record): float
    {
        $hoursWorked = $record->hours_worked;

        if ($hoursWorked !== null) {
            return (float) $hoursWorked * 60;
        }

        if (!$record->check_in || !$record->check_out) {
            return 0;
        }

        try {
            $date = $record->date ? Carbon::parse($record->date)->toDateString() : null;
            $checkIn = $date
                ? Carbon::parse($date . ' ' . $record->check_in)
                : Carbon::parse($record->check_in);
            $checkOut = $date
                ? Carbon::parse($date . ' ' . $record->check_out)
                : Carbon::parse($record->check_out);
            if ($record->is_hr ?? false) {
                $scheduleStart = Carbon::parse(($date ?? $checkIn->toDateString()) . ' 08:00');
                $scheduleEnd = Carbon::parse(($date ?? $checkOut->toDateString()) . ' 16:00');
                $paidStart = $checkIn->lessThan($scheduleStart) ? $scheduleStart : $checkIn;
                $paidEnd = $checkOut->greaterThan($scheduleEnd) ? $scheduleEnd : $checkOut;

                if ($paidEnd->lessThanOrEqualTo($paidStart)) {
                    return 0;
                }

                return max(0, $paidStart->diffInMinutes($paidEnd));
            }

            return max(0, $checkIn->diffInMinutes($checkOut));
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function calculateScheduledWorkedMinutesForDate($recordsForDate, string $date): float
    {
        if ($recordsForDate->isEmpty()) {
            return 0;
        }

        $scheduleStart = Carbon::parse($date . ' 08:00', 'Asia/Manila');
        $scheduleEnd = Carbon::parse($date . ' 16:00', 'Asia/Manila');
        $totalMinutes = 0.0;

        foreach ($recordsForDate as $record) {
            if (empty($record->check_in) || empty($record->check_out)) {
                continue;
            }

            try {
                $checkIn = Carbon::parse($date . ' ' . $record->check_in, 'Asia/Manila');
                $checkOut = Carbon::parse($date . ' ' . $record->check_out, 'Asia/Manila');
            } catch (\Exception $e) {
                continue;
            }

            $paidStart = $checkIn->greaterThan($scheduleStart) ? $checkIn : $scheduleStart;
            $paidEnd = $checkOut->lessThan($scheduleEnd) ? $checkOut : $scheduleEnd;

            if ($paidEnd->lessThanOrEqualTo($paidStart)) {
                continue;
            }

            $totalMinutes += $paidStart->diffInMinutes($paidEnd);
        }

        return max(0, $totalMinutes);
    }

    private function buildPayrollRow($employee, $monthlySalary, $dailyRate, $hourlyRate, $perMinuteRate, Carbon $periodStart, Carbon $periodEnd, $presentDays, $absentDays, $lateMinutes, $workingDays)
    {
        $grossEarnings = $dailyRate * $presentDays;
        $absenceDeductions = 0;
        $lateDeductions = 0;
        $totalDeductions = 0;
        $netPay = $grossEarnings;

        return [
            'employee_id' => $employee->id,
            'employee_name' => trim($employee->first_name . ' ' . $employee->last_name),
            'position' => $employee->position,
            'department' => $employee->department,
            'hire_date' => $employee->hire_date,
            'rates' => [
                'monthly' => round($monthlySalary, 2),
                'daily' => round($dailyRate, 2),
                'hourly' => round($hourlyRate, 2),
                'per_minute' => round($perMinuteRate, 4),
            ],
            'period' => [
                'start_date' => $periodStart->toDateString(),
                'end_date' => $periodEnd->toDateString(),
            ],
            'days' => [
                'working_days' => $workingDays,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
            ],
            'late_minutes' => round($lateMinutes, 2),
            'earnings' => [
                'gross' => round($grossEarnings, 2),
                'net' => round($netPay, 2),
            ],
            'deductions' => [
                'absence' => round($absenceDeductions, 2),
                'late_undertime' => round($lateDeductions, 2),
                'total' => round($totalDeductions, 2),
            ],
        ];
    }

    private function calculatePhilippineStatutoryDeductions(float $monthlySalary, float $grossEarnings, string $payPeriodLabel): array
    {
        $rateConfig = $this->resolveStatutoryRateConfig($payPeriodLabel);

        if ($monthlySalary <= 0 || $grossEarnings <= 0) {
            return [
                'sss' => 0.0,
                'philhealth' => 0.0,
                'pagibig' => 0.0,
                'withholding_tax' => 0.0,
                'total' => 0.0,
                'basis' => [
                    'country' => 'Philippines',
                    'is_taxable' => false,
                    'periods_per_month' => 2,
                    'periods_per_year' => 24,
                    'taxable_compensation_period' => 0.0,
                    'annualized_taxable_compensation' => 0.0,
                    'sss' => [
                        'law' => 'SSS Act of 2018 (RA 11199)',
                        'employee_rate' => $rateConfig['sss_employee_rate'],
                        'msc_floor' => $rateConfig['sss_msc_floor'],
                        'msc_ceiling' => $rateConfig['sss_msc_ceiling'],
                        'monthly_salary_credit' => 0.0,
                        'monthly_employee_share' => 0.0,
                        'per_period_employee_share' => 0.0,
                    ],
                    'philhealth' => [
                        'law' => 'Universal Health Care Act (RA 11223)',
                        'total_premium_rate' => $rateConfig['philhealth_total_rate'],
                        'employee_share_rate' => $rateConfig['philhealth_employee_share_rate'],
                        'salary_floor' => $rateConfig['philhealth_salary_floor'],
                        'salary_ceiling' => $rateConfig['philhealth_salary_ceiling'],
                        'premium_base' => 0.0,
                        'monthly_employee_share' => 0.0,
                        'per_period_employee_share' => 0.0,
                    ],
                    'pagibig' => [
                        'law' => 'Pag-IBIG Fund HDMF law and standard employee rates',
                        'employee_rate_low' => $rateConfig['pagibig_employee_rate_low'],
                        'employee_rate_high' => $rateConfig['pagibig_employee_rate_high'],
                        'salary_threshold' => $rateConfig['pagibig_salary_threshold'],
                        'salary_cap' => $rateConfig['pagibig_salary_cap'],
                        'monthly_employee_share' => 0.0,
                        'per_period_employee_share' => 0.0,
                    ],
                    'withholding_tax' => [
                        'law' => 'TRAIN Law (RA 10963) graduated annual tax table',
                        'annual_tax_due' => 0.0,
                        'per_period_withholding' => 0.0,
                    ],
                ],
            ];
        }

        $periodsPerMonth = $this->resolvePayrollPeriodDivisor($payPeriodLabel);
        $periodsPerYear = $periodsPerMonth * 12;

        // SSS employee share for regular private employees (using 2025 onward MSC range).
        $mscStep = max(1, (float) $rateConfig['sss_msc_step']);
        $msc = ceil($monthlySalary / $mscStep) * $mscStep;
        $msc = max((float) $rateConfig['sss_msc_floor'], min($msc, (float) $rateConfig['sss_msc_ceiling']));
        $sssMonthlyEmployee = $msc * (float) $rateConfig['sss_employee_rate'];
        $sssPerPeriod = $sssMonthlyEmployee / $periodsPerMonth;

        // PhilHealth employee share (half of 5% total premium) with salary floor/cap.
        $philHealthPremiumBase = min(
            max($monthlySalary, (float) $rateConfig['philhealth_salary_floor']),
            (float) $rateConfig['philhealth_salary_ceiling']
        );
        $philHealthMonthlyEmployee = $philHealthPremiumBase * (float) $rateConfig['philhealth_employee_share_rate'];
        $philHealthPerPeriod = $philHealthMonthlyEmployee / $periodsPerMonth;

        // Pag-IBIG employee share: 1% up to 1,500, else 2%; compensation capped at 5,000.
        $pagibigRate = $monthlySalary <= (float) $rateConfig['pagibig_salary_threshold']
            ? (float) $rateConfig['pagibig_employee_rate_low']
            : (float) $rateConfig['pagibig_employee_rate_high'];
        $pagibigCompensationBase = min($monthlySalary, (float) $rateConfig['pagibig_salary_cap']);
        $pagibigMonthlyEmployee = $pagibigCompensationBase * $pagibigRate;
        $pagibigPerPeriod = $pagibigMonthlyEmployee / $periodsPerMonth;

        // TRAIN withholding tax from annualized taxable compensation.
        $taxableCompensationPeriod = max(0, $grossEarnings - ($sssPerPeriod + $philHealthPerPeriod + $pagibigPerPeriod));
        $annualTaxable = $taxableCompensationPeriod * $periodsPerYear;
        $annualTax = $this->calculateTrainAnnualTax($annualTaxable, $rateConfig['train_tax_brackets'] ?? []);
        $withholdingPerPeriod = $annualTax / $periodsPerYear;

        $statutoryTotal = $sssPerPeriod + $philHealthPerPeriod + $pagibigPerPeriod + $withholdingPerPeriod;
        $isTaxable = $annualTaxable > 250000;

        return [
            'sss' => $sssPerPeriod,
            'philhealth' => $philHealthPerPeriod,
            'pagibig' => $pagibigPerPeriod,
            'withholding_tax' => $withholdingPerPeriod,
            'total' => $statutoryTotal,
            'basis' => [
                'country' => 'Philippines',
                'is_taxable' => $isTaxable,
                'periods_per_month' => $periodsPerMonth,
                'periods_per_year' => $periodsPerYear,
                'taxable_compensation_period' => round($taxableCompensationPeriod, 2),
                'annualized_taxable_compensation' => round($annualTaxable, 2),
                'sss' => [
                    'law' => 'SSS Act of 2018 (RA 11199)',
                    'employee_rate' => (float) $rateConfig['sss_employee_rate'],
                    'msc_floor' => (float) $rateConfig['sss_msc_floor'],
                    'msc_ceiling' => (float) $rateConfig['sss_msc_ceiling'],
                    'monthly_salary_credit' => round($msc, 2),
                    'monthly_employee_share' => round($sssMonthlyEmployee, 2),
                    'per_period_employee_share' => round($sssPerPeriod, 2),
                ],
                'philhealth' => [
                    'law' => 'Universal Health Care Act (RA 11223)',
                    'total_premium_rate' => (float) $rateConfig['philhealth_total_rate'],
                    'employee_share_rate' => (float) $rateConfig['philhealth_employee_share_rate'],
                    'salary_floor' => (float) $rateConfig['philhealth_salary_floor'],
                    'salary_ceiling' => (float) $rateConfig['philhealth_salary_ceiling'],
                    'premium_base' => round($philHealthPremiumBase, 2),
                    'monthly_employee_share' => round($philHealthMonthlyEmployee, 2),
                    'per_period_employee_share' => round($philHealthPerPeriod, 2),
                ],
                'pagibig' => [
                    'law' => 'Pag-IBIG Fund HDMF law and standard employee rates',
                    'employee_rate_low' => (float) $rateConfig['pagibig_employee_rate_low'],
                    'employee_rate_high' => (float) $rateConfig['pagibig_employee_rate_high'],
                    'salary_threshold' => (float) $rateConfig['pagibig_salary_threshold'],
                    'salary_cap' => (float) $rateConfig['pagibig_salary_cap'],
                    'selected_employee_rate' => $pagibigRate,
                    'compensation_base' => round($pagibigCompensationBase, 2),
                    'monthly_employee_share' => round($pagibigMonthlyEmployee, 2),
                    'per_period_employee_share' => round($pagibigPerPeriod, 2),
                ],
                'withholding_tax' => [
                    'law' => 'TRAIN Law (RA 10963) graduated annual tax table',
                    'annual_tax_due' => round($annualTax, 2),
                    'per_period_withholding' => round($withholdingPerPeriod, 2),
                ],
            ],
        ];
    }

    private function resolveStatutoryRateConfig(string $payPeriodLabel): array
    {
        $asOfDate = $this->resolvePayrollDateFromLabel($payPeriodLabel);

        $rateRow = PayrollStatutoryRate::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $asOfDate->toDateString())
            ->where(function ($query) use ($asOfDate) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $asOfDate->toDateString());
            })
            ->orderByDesc('effective_from')
            ->first();

        if ($rateRow) {
            return [
                'sss_employee_rate' => (float) $rateRow->sss_employee_rate,
                'sss_msc_step' => (float) $rateRow->sss_msc_step,
                'sss_msc_floor' => (float) $rateRow->sss_msc_floor,
                'sss_msc_ceiling' => (float) $rateRow->sss_msc_ceiling,
                'philhealth_total_rate' => (float) $rateRow->philhealth_total_rate,
                'philhealth_employee_share_rate' => (float) $rateRow->philhealth_employee_share_rate,
                'philhealth_salary_floor' => (float) $rateRow->philhealth_salary_floor,
                'philhealth_salary_ceiling' => (float) $rateRow->philhealth_salary_ceiling,
                'pagibig_employee_rate_low' => (float) $rateRow->pagibig_employee_rate_low,
                'pagibig_employee_rate_high' => (float) $rateRow->pagibig_employee_rate_high,
                'pagibig_salary_threshold' => (float) $rateRow->pagibig_salary_threshold,
                'pagibig_salary_cap' => (float) $rateRow->pagibig_salary_cap,
                'train_tax_brackets' => is_array($rateRow->train_tax_brackets) ? $rateRow->train_tax_brackets : [],
            ];
        }

        return [
            'sss_employee_rate' => 0.05,
            'sss_msc_step' => 500,
            'sss_msc_floor' => 5000,
            'sss_msc_ceiling' => 35000,
            'philhealth_total_rate' => 0.05,
            'philhealth_employee_share_rate' => 0.025,
            'philhealth_salary_floor' => 10000,
            'philhealth_salary_ceiling' => 100000,
            'pagibig_employee_rate_low' => 0.01,
            'pagibig_employee_rate_high' => 0.02,
            'pagibig_salary_threshold' => 1500,
            'pagibig_salary_cap' => 5000,
            'train_tax_brackets' => [
                ['min' => 0, 'max' => 250000, 'base' => 0, 'rate' => 0],
                ['min' => 250000, 'max' => 400000, 'base' => 0, 'rate' => 0.15],
                ['min' => 400000, 'max' => 800000, 'base' => 22500, 'rate' => 0.20],
                ['min' => 800000, 'max' => 2000000, 'base' => 102500, 'rate' => 0.25],
                ['min' => 2000000, 'max' => 8000000, 'base' => 402500, 'rate' => 0.30],
                ['min' => 8000000, 'max' => null, 'base' => 2202500, 'rate' => 0.35],
            ],
        ];
    }

    private function resolvePayrollDateFromLabel(string $payPeriodLabel): Carbon
    {
        if (preg_match('/^(\d{4})-(\d{2}) \((26-10|11-25)\)$/', $payPeriodLabel, $matches)) {
            $year = (int) $matches[1];
            $month = (int) $matches[2];
            $range = $matches[3];

            if ($range === '26-10') {
                return Carbon::createFromDate($year, $month, 10)->startOfDay();
            }

            return Carbon::createFromDate($year, $month, 25)->startOfDay();
        }

        if (preg_match('/^(\d{4}-\d{2}-\d{2}) to (\d{4}-\d{2}-\d{2})$/', $payPeriodLabel, $matches)) {
            return Carbon::parse($matches[2])->startOfDay();
        }

        return Carbon::now('Asia/Manila')->startOfDay();
    }

    private function resolvePayrollPeriodDivisor(string $payPeriodLabel): float
    {
        if (preg_match('/\(26-10\)|\(11-25\)/', $payPeriodLabel)) {
            return 2.0;
        }

        return 2.0;
    }

    private function calculateTrainAnnualTax(float $annualTaxable, array $brackets = []): float
    {
        if (!empty($brackets)) {
            foreach ($brackets as $bracket) {
                $min = (float) ($bracket['min'] ?? 0);
                $maxRaw = $bracket['max'] ?? null;
                $max = $maxRaw === null ? null : (float) $maxRaw;
                $base = (float) ($bracket['base'] ?? 0);
                $rate = (float) ($bracket['rate'] ?? 0);

                $withinLowerBound = $annualTaxable > $min;
                $withinUpperBound = $max === null ? true : ($annualTaxable <= $max);
                if (!$withinLowerBound || !$withinUpperBound) {
                    continue;
                }

                return max(0, $base + (($annualTaxable - $min) * $rate));
            }
        }

        if ($annualTaxable <= 250000) {
            return 0.0;
        }

        if ($annualTaxable <= 400000) {
            return ($annualTaxable - 250000) * 0.15;
        }

        if ($annualTaxable <= 800000) {
            return 22500 + (($annualTaxable - 400000) * 0.20);
        }

        if ($annualTaxable <= 2000000) {
            return 102500 + (($annualTaxable - 800000) * 0.25);
        }

        if ($annualTaxable <= 8000000) {
            return 402500 + (($annualTaxable - 2000000) * 0.30);
        }

        return 2202500 + (($annualTaxable - 8000000) * 0.35);
    }

    private function payrollHasTrainingCenterColumn(): bool
    {
        $table = (new HrPayroll())->getTable();

        return Schema::hasColumn($table, 'training_center_id');
    }

    private function payrollScopedQuery(?int $trainingCenterId)
    {
        $query = HrPayroll::query();

        if (!$trainingCenterId) {
            return $query;
        }

        if ($this->payrollHasTrainingCenterColumn()) {
            return $query->where('training_center_id', $trainingCenterId);
        }

        return $query->whereHas('employee', function ($employeeQuery) use ($trainingCenterId) {
            $employeeQuery->where('training_center_id', $trainingCenterId);
        });
    }

    private function normalizeEmail(?string $email): ?string
    {
        if (!is_string($email)) {
            return null;
        }

        $normalized = strtolower(trim($email));
        return $normalized !== '' ? $normalized : null;
    }

    private function resolveEmployeeHireDate($employee, ?HrEmployee $matchedHrEmployee): ?Carbon
    {
        $candidateDates = [
            $employee->hire_date ?? null,
            $matchedHrEmployee?->hire_date ?? null,
            $employee->created_at ?? null,
        ];

        $email = $this->normalizeEmail($employee->email ?? null);
        if ($email) {
            $hrEmployeeByEmail = HrEmployee::query()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->when(!empty($employee->training_center_id), function ($query) use ($employee) {
                    $query->where('training_center_id', $employee->training_center_id);
                })
                ->orderBy('id')
                ->first();

            if ($hrEmployeeByEmail?->hire_date) {
                $candidateDates[] = $hrEmployeeByEmail->hire_date;
            }
        }

        $parsedDates = [];
        foreach ($candidateDates as $candidateDate) {
            if (empty($candidateDate) || $candidateDate === '0000-00-00') {
                continue;
            }

            try {
                $parsedDates[] = Carbon::parse($candidateDate)->startOfDay();
            } catch (\Exception $e) {
                continue;
            }
        }

        // Use the latest known start date to avoid counting absences before an account exists.
        if (!empty($parsedDates)) {
            return collect($parsedDates)->sortByDesc(fn (Carbon $date) => $date->timestamp)->first();
        }

        if (!empty($employee->created_at)) {
            try {
                return Carbon::parse($employee->created_at)->startOfDay();
            } catch (\Exception $e) {
                // Ignore invalid date and return null.
            }
        }

        return null;
    }

    private function normalizePersonName(?string $name): ?string
    {
        if (!is_string($name)) {
            return null;
        }

        $normalized = strtolower(trim(preg_replace('/\s+/', ' ', $name)));
        return $normalized !== '' ? $normalized : null;
    }

    private function buildHrEmployeeBucketsByEmail($hrEmployees)
    {
        return collect($hrEmployees)
            ->filter(fn ($hrEmployee) => !empty($hrEmployee->email))
            ->groupBy(fn ($hrEmployee) => $this->normalizeEmail($hrEmployee->email))
            ->map(function ($group) {
                $ordered = collect($group)->sortBy('id')->values();
                $primary = $ordered->first();

                return [
                    'primary' => $primary,
                    'ids' => $ordered->pluck('id')->filter()->values()->all(),
                ];
            });
    }

    private function buildHrEmployeeBucketsByName($hrEmployees)
    {
        return collect($hrEmployees)
            ->filter(fn ($hrEmployee) => !empty($hrEmployee->name))
            ->groupBy(fn ($hrEmployee) => $this->normalizePersonName($hrEmployee->name))
            ->map(function ($group) {
                $ordered = collect($group)->sortBy('id')->values();
                $primary = $ordered->first();

                return [
                    'primary' => $primary,
                    'ids' => $ordered->pluck('id')->filter()->values()->all(),
                ];
            });
    }

    private function resolvePayrollStatusForEmployeeIds($hrEmployeeIds, $existingPayroll): string
    {
        if (collect($hrEmployeeIds)->isEmpty()) {
            return 'pending';
        }

        $priority = [
            'released' => 6,
            'finance_approved' => 5,
            'hr_approved' => 4,
            'owner_rejected' => 3,
            'finance_rejected' => 2,
            'pending' => 1,
        ];

        $topStatus = 'pending';
        $topScore = $priority[$topStatus];

        foreach ($hrEmployeeIds as $id) {
            if (!$existingPayroll->has($id)) {
                continue;
            }

            $status = (string) ($existingPayroll->get($id)->status ?? 'pending');
            $score = $priority[$status] ?? 0;
            if ($score > $topScore) {
                $topStatus = $status;
                $topScore = $score;
            }
        }

        return $topStatus;
    }

    private function canAccessPayrollApprovalQueue(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->isOwner()) {
            return true;
        }

        return $this->userHasAnyPermission($user, [
            'finance_view',
            'finance_manage',
            'finance_approve_reject',
            'finance_full_access',
            'finance_payroll_view',
            'finance_payroll_manage',
            'finance_payroll_approve_reject',
            'finance_payroll_full_access',
            'finance_payables_view',
            'finance_payables_manage',
            'finance_payables_approve_reject',
            'finance_payables_full_access',
        ]);
    }

    private function canFinanceReviewPayroll(?User $user): bool
    {
        if (!$user || $user->isOwner()) {
            return false;
        }

        return $this->userHasAnyPermission($user, [
            'finance_manage',
            'finance_approve_reject',
            'finance_full_access',
            'finance_payroll_manage',
            'finance_payroll_approve_reject',
            'finance_payroll_full_access',
        ]);
    }

    private function userHasAnyPermission(?User $user, array $permissionNames): bool
    {
        if (!$user || !method_exists($user, 'getAllPermissions')) {
            return false;
        }

        $granted = collect($user->getAllPermissions()->pluck('name')->toArray())
            ->map(fn ($name) => strtolower((string) $name));

        foreach ($permissionNames as $permissionName) {
            if ($granted->contains(strtolower((string) $permissionName))) {
                return true;
            }
        }

        return false;
    }

    private function canManagePayrollOperations(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->userHasAnyPermission($user, [
            'payroll_manage',
            'payroll_approve_reject',
            'payroll_full_access',
            'finance_manage',
            'finance_approve_reject',
            'finance_full_access',
            'finance_payroll_manage',
            'finance_payroll_approve_reject',
            'finance_payroll_full_access',
        ]);
    }
}