<?php

namespace App\Console\Commands;

use App\Models\HrAttendance;
use App\Models\HrEmployee;
use App\Models\HrLeaveRequest;
use App\Models\Holiday;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class MarkAbsentEmployees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:mark-absences {--date= : The date to mark absences for (Y-m-d format). Defaults to today}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark employees as absent if they did not check in for the day (starting from hire date)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get the target date (default to today)
        $dateOption = $this->option('date');
        $targetDate = $dateOption ? Carbon::parse($dateOption) : Carbon::today();
        
        $this->info("Marking absences for: {$targetDate->toDateString()}");

        // Skip weekends (Saturday = 6, Sunday = 0)
        if ($targetDate->dayOfWeek === Carbon::SATURDAY || $targetDate->dayOfWeek === Carbon::SUNDAY) {
            $this->info("Skipping weekend date: {$targetDate->format('l, Y-m-d')}");
            return 0;
        }

        // Get all active employees
        $employees = HrEmployee::where('status', 'active')->get();
        $this->info("Found {$employees->count()} active employee(s)");

        $markedCount = 0;
        $skippedCount = 0;

        foreach ($employees as $employee) {
            // Check if hire date is after the target date
            if ($employee->hire_date && Carbon::parse($employee->hire_date)->isAfter($targetDate)) {
                $this->line("  - {$employee->name}: Not yet hired on this date (hire date: {$employee->hire_date})");
                $skippedCount++;
                continue;
            }

            // Check if employee has an attendance record for this date
            $existingAttendance = HrAttendance::where('employee_id', $employee->id)
                ->where('date', $targetDate->toDateString())
                ->first();

            // If attendance record exists with a check-in, skip (employee was present)
            if ($existingAttendance && $existingAttendance->check_in) {
                $this->line("  - {$employee->name}: Already checked in (present)");
                $skippedCount++;
                continue;
            }

            // If attendance record exists but no check-in, update it to absent
            if ($existingAttendance && !$existingAttendance->check_in) {
                $existingAttendance->update(['status' => 'absent']);
                $this->sendAbsenceNotification($employee, $existingAttendance, $targetDate);
                $this->line("  ✓ {$employee->name}: Updated to absent (no check-in) and notified");
                $markedCount++;
                continue;
            }

            // Check if it's a holiday for their training center
            $isHoliday = Holiday::where('training_center_id', $employee->training_center_id)
                ->where('date', $targetDate->toDateString())
                ->exists();

            if ($isHoliday) {
                $this->line("  - {$employee->name}: Holiday");
                $skippedCount++;
                continue;
            }

            // Check if employee has approved leave for this date
            $hasApprovedLeave = HrLeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('start_date', '<=', $targetDate->toDateString())
                ->where('end_date', '>=', $targetDate->toDateString())
                ->exists();

            if ($hasApprovedLeave) {
                $this->line("  - {$employee->name}: On approved leave");
                $skippedCount++;
                continue;
            }

            // Mark as absent
            $attendance = HrAttendance::create([
                'training_center_id' => $employee->training_center_id,
                'employee_id' => $employee->id,
                'date' => $targetDate->toDateString(),
                'check_in' => null,
                'check_out' => null,
                'status' => 'absent',
            ]);

            // Send notification to employee asking for explanation
            $this->sendAbsenceNotification($employee, $attendance, $targetDate);

            $this->line("  ✓ {$employee->name}: Marked absent and notified");
            $markedCount++;
        }

        $this->info("\nSummary:");
        $this->info("  - Marked absent: {$markedCount}");
        $this->info("  - Skipped: {$skippedCount}");
        $this->info("  - Total processed: " . ($markedCount + $skippedCount));

        return 0;
    }

    /**
     * Send notification to employee about their absence
     */
    private function sendAbsenceNotification($employee, $attendance, $absenceDate)
    {
        $user = $this->findUserForEmployee($employee);

        if (!$user) {
            $this->warn("    Warning: No user account found for {$employee->name} to send notification");
            return;
        }

        Notification::create([
            'user_id' => $user->id,
            'training_center_id' => $employee->training_center_id,
            'type' => 'absence_marked',
            'title' => 'Absence Recorded',
            'message' => "You were marked absent on " . $absenceDate->format('F d, Y') . ". Please provide an explanation.",
            'data' => [
                'attendance_id' => $attendance->id,
                'absence_date' => $absenceDate->toDateString(),
                'employee_id' => $employee->id,
                'requires_explanation' => true,
            ],
            'is_read' => false,
        ]);
    }

    /**
     * Resolve the most likely user account for an HR employee.
     */
    private function findUserForEmployee(HrEmployee $employee): ?User
    {
        $trainingCenterId = $employee->training_center_id;
        $employeeEmail = strtolower(trim((string) $employee->email));
        $employeeName = strtolower(trim((string) $employee->name));

        $query = User::query()
            ->where('training_center_id', $trainingCenterId)
            ->where(function ($q) use ($employeeEmail, $employeeName) {
                if ($employeeEmail !== '') {
                    $q->orWhereRaw('LOWER(TRIM(email)) = ?', [$employeeEmail]);
                }

                if ($employeeName !== '') {
                    $q->orWhereRaw(
                        'LOWER(TRIM(REGEXP_REPLACE(CONCAT_WS(" ", first_name, middle_name, last_name), "\\\\s+", " "))) = ?',
                        [$employeeName]
                    )->orWhereRaw(
                        'LOWER(TRIM(REGEXP_REPLACE(CONCAT_WS(" ", first_name, last_name), "\\\\s+", " "))) = ?',
                        [$employeeName]
                    );
                }
            })
            ->orderByRaw(
                'CASE WHEN LOWER(TRIM(email)) = ? THEN 0 ELSE 1 END',
                [$employeeEmail !== '' ? $employeeEmail : '__no_email_match__']
            )
            ->orderBy('id');

        // Fallback for DB engines without REGEXP_REPLACE support.
        try {
            return $query->first();
        } catch (\Throwable $e) {
            return User::where('training_center_id', $trainingCenterId)
                ->where(function ($q) use ($employeeEmail, $employeeName) {
                    if ($employeeEmail !== '') {
                        $q->orWhereRaw('LOWER(TRIM(email)) = ?', [$employeeEmail]);
                    }

                    if ($employeeName !== '') {
                        $q->orWhereRaw('LOWER(TRIM(CONCAT(first_name, " ", last_name))) = ?', [$employeeName]);
                    }
                })
                ->orderBy('id')
                ->first();
        }
    }
}

