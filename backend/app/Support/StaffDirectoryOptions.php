<?php

namespace App\Support;

class StaffDirectoryOptions
{
    private const DEPARTMENT_POSITIONS = [
        'Human Resources' => ['Human Resources Manager', 'Human Resources Staff', 'Recruitment Specialist', 'Compensation and Benefits Officer'],
        'Training' => ['Head Coach', 'Trainer', 'Assistant Trainer', 'Program Coordinator'],
        'Management' => ['Manager', 'Operations Manager', 'Department Supervisor'],
        'Finance' => ['Finance Manager', 'Finance Staff', 'Payroll Officer', 'Accounting Assistant'],
        'Front Desk' => ['Front Desk Supervisor', 'Front Desk Staff', 'Receptionist'],
        'Operations' => ['Operations Staff', 'Maintenance Staff', 'Facilities Coordinator'],
    ];

    public static function departments(): array
    {
        return array_keys(self::DEPARTMENT_POSITIONS);
    }

    public static function positionsForDepartment(?string $department): array
    {
        if (!$department || !array_key_exists($department, self::DEPARTMENT_POSITIONS)) {
            return [];
        }

        return self::DEPARTMENT_POSITIONS[$department];
    }

    public static function isValidDepartment(?string $department): bool
    {
        if ($department === null || trim($department) === '') {
            return true;
        }

        return in_array($department, self::departments(), true);
    }

    public static function isValidCombination(?string $department, ?string $position): bool
    {
        $hasDepartment = $department !== null && trim($department) !== '';
        $hasPosition = $position !== null && trim($position) !== '';

        if (!$hasDepartment && !$hasPosition) {
            return true;
        }

        if (!$hasDepartment && $hasPosition) {
            return false;
        }

        if ($hasDepartment && !$hasPosition) {
            return self::isValidDepartment($department);
        }

        return in_array($position, self::positionsForDepartment($department), true);
    }
}
