# Automatic Attendance Absence Marking

## Overview
The system automatically marks employees as absent if they don't check in for a day. This runs automatically every day at 11:59 PM (23:59).

## How It Works

### Automatic Execution
- **Schedule**: Runs daily at 11:59 PM (23:59)
- **Command**: `attendance:mark-absences`
- **Purpose**: Marks employees absent for the current day if they haven't checked in

### Logic
The system will mark an employee as absent if:
1. They are an **active employee** (status = 'active')
2. They did **NOT check in** for that day (no check-in time recorded)
3. It's **NOT a weekend** (Saturday/Sunday)
4. It's **NOT a holiday** for their training center
5. They are **NOT on approved leave**
6. Their **hire date** is on or before the target date (**employees cannot be marked absent before their hire date**)

**Important Notes**:
- The command checks hire dates FIRST before processing, ensuring employees are never marked absent for dates before they were hired
- If an attendance record exists but has no check-in, it will be updated to 'absent' status
- If an employee checked in (even without checking out), they will NOT be marked absent
- Employees marked absent automatically receive a notification asking for an explanation

### Excluded Employee Types
The following are **NOT** affected by automatic absence marking:
- Owner accounts (they don't use attendance)
- Admin accounts
- Member accounts

### Employee Types Affected
All employee-type accounts will be checked:
- HR staff
- Managers
- Finance staff
- Frontdesk staff
- Regular employees

## Manual Testing

### Run for Today
```bash
php artisan attendance:mark-absences
```

### Run for a Specific Date
```bash
php artisan attendance:mark-absences --date=2026-02-17
```

### Backfill Historical Absences
To mark absences for a range of past dates (e.g., to populate historical data):
```bash
php artisan attendance:backfill-absences 2026-01-01 2026-02-17
```

This will process each day in the range and mark absences for employees who:
- Were hired on or before that date
- Did not check in
- Were not on leave or holiday

**Note**: This is useful when:
- Setting up the system for the first time
- Recovering from missed automated runs
- Importing employees with historical hire dates

### Testing the Scheduler (Local Development)
To test that the scheduler is working:
```bash
php artisan schedule:run
```

To run the scheduler continuously (keeps checking every minute):
```bash
php artisan schedule:work
```

## Production Setup

### On Linux/Mac Servers
Add this to your crontab (`crontab -e`):
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### On Windows Servers
Create a scheduled task that runs every minute:
```bash
cd C:\path-to-your-project
php artisan schedule:run
```

## Database Impact

### Created Records
When marking an employee absent, the system creates a record in `hr_attendance` table:
```php
[
    'training_center_id' => employee's training center,
    'employee_id' => employee ID,
    'date' => target date,
    'check_in' => null,
    'check_out' => null,
    'status' => 'absent',
]
```

### No Payroll Impact
Absent records (with null check_in and check_out) will show 0 hours worked in payroll calculations.

## Command Output Example
```
Marking absences for: 2026-02-18
Found 15 active employee(s)
  - John Doe: Not yet hired on this date (hire date: 2026-02-20)
  - Jane Smith: Already has attendance record
  - Bob Johnson: On approved leave
  - Alice Wong: Holiday
  ✓ Charlie Brown: Marked absent and notified
  ✓ David Lee: Marked absent and notified

Summary:
  - Marked absent: 2
  - Skipped: 4
  - Total processed: 6
```

**Note**: When employe​es are marked absent, they receive a notification asking them to submit an explanation. See [ABSENCE_MANAGEMENT_SYSTEM.md](ABSENCE_MANAGEMENT_SYSTEM.md) for details.

## Troubleshooting

### Check if command is registered
```bash
php artisan list
```
Look for `attendance:mark-absences` in the output.

### Check scheduled commands
```bash
php artisan schedule:list
```

### View recent absences
Query the database:
```sql
SELECT e.name, a.date, a.status 
FROM hr_attendance a
JOIN hr_employees e ON a.employee_id = e.id
WHERE a.status = 'absent'
ORDER BY a.date DESC;
```

## Notes
- The system runs at 11:59 PM to give employees the full day to check in
- Weekends are automatically excluded (no absence marking)
- Holidays are training center-specific
- Leave requests must be in 'approved' status to exclude the employee
- Inactive employees are not processed
