<?php

namespace App\Support;

class RbacPermissionCatalog
{
    public static function guardName(): string
    {
        return 'sanctum';
    }

    private const ACTIONS = [
        ['key' => 'view', 'label' => 'View', 'include_in_matrix' => true],
        ['key' => 'manage', 'label' => 'Manage', 'include_in_matrix' => true],
        ['key' => 'approve_reject', 'label' => 'Approve/Reject', 'include_in_matrix' => true],
        ['key' => 'full_access', 'label' => 'Full Access', 'include_in_matrix' => false],
    ];

    private const MODULES = [
        ['key' => 'dashboard_reports', 'name' => 'Dashboard & Reports', 'location_key' => 'training_center', 'location_label' => 'Training Center', 'include_in_matrix' => true],
        ['key' => 'staff_accounts', 'name' => 'Staff Accounts', 'location_key' => 'training_center', 'location_label' => 'Training Center', 'include_in_matrix' => true],
        ['key' => 'location_management', 'name' => 'Location Management', 'location_key' => 'training_center', 'location_label' => 'Training Center', 'include_in_matrix' => true],
        ['key' => 'employees', 'name' => 'Staff Members', 'location_key' => 'human_resources', 'location_label' => 'Human Resources', 'include_in_matrix' => true],
        ['key' => 'attendance', 'name' => 'Attendance', 'location_key' => 'human_resources', 'location_label' => 'Human Resources', 'include_in_matrix' => false],
        ['key' => 'leave_management', 'name' => 'Leave Management', 'location_key' => 'human_resources', 'location_label' => 'Human Resources', 'include_in_matrix' => true],
        ['key' => 'payroll', 'name' => 'Payroll', 'location_key' => 'human_resources', 'location_label' => 'Human Resources', 'include_in_matrix' => true],
        ['key' => 'training_sessions', 'name' => 'Training Sessions', 'location_key' => 'human_resources', 'location_label' => 'Human Resources', 'include_in_matrix' => true],
        ['key' => 'calendar_holidays', 'name' => 'Calendar Holidays', 'location_key' => 'human_resources', 'location_label' => 'Human Resources', 'include_in_matrix' => false],
        ['key' => 'finance', 'name' => 'Finance Workspace', 'location_key' => 'finance_department', 'location_label' => 'Finance Department', 'include_in_matrix' => false],
        ['key' => 'finance_accounting', 'name' => 'Financial Accounting', 'location_key' => 'finance_department', 'location_label' => 'Finance Department', 'include_in_matrix' => true],
        ['key' => 'finance_receivables', 'name' => 'Receivables Management', 'location_key' => 'finance_department', 'location_label' => 'Finance Department', 'include_in_matrix' => true],
        ['key' => 'finance_payables', 'name' => 'Payables and Disbursements', 'location_key' => 'finance_department', 'location_label' => 'Finance Department', 'include_in_matrix' => true],
        ['key' => 'finance_payroll', 'name' => 'Payroll Authorization', 'location_key' => 'finance_department', 'location_label' => 'Finance Department', 'include_in_matrix' => true],
        ['key' => 'frontdesk', 'name' => 'Frontdesk Workspace', 'location_key' => 'frontdesk_department', 'location_label' => 'Frontdesk Department', 'include_in_matrix' => false],
        ['key' => 'frontdesk_memberships', 'name' => 'Membership Desk', 'location_key' => 'frontdesk_department', 'location_label' => 'Frontdesk Department', 'include_in_matrix' => true],
        ['key' => 'frontdesk_announcements', 'name' => 'Announcements Desk', 'location_key' => 'frontdesk_department', 'location_label' => 'Frontdesk Department', 'include_in_matrix' => true],
    ];

    public static function allPermissionNames(): array
    {
        $permissions = [];

        foreach (self::MODULES as $module) {
            foreach (self::ACTIONS as $action) {
                $permissions[] = self::buildPermissionName($module['key'], $action['key']);
            }
        }

        return array_values(array_unique($permissions));
    }

    public static function mandatoryStaffPermissionNames(): array
    {
        return [
            'attendance_view',
            'attendance_manage',
            'calendar_holidays_view',
        ];
    }

    public static function matrixModules(): array
    {
        return array_values(array_filter(self::MODULES, static fn (array $module) => (bool) ($module['include_in_matrix'] ?? false)));
    }

    public static function matrixActions(): array
    {
        return array_values(array_filter(self::ACTIONS, static fn (array $action) => (bool) ($action['include_in_matrix'] ?? false)));
    }

    public static function permissionsForRole(string $roleName): array
    {
        $role = strtolower(trim($roleName));

        return match ($role) {
            'admin', 'owner' => self::allPermissionNames(),
            'manager' => self::permissionsForModules(['dashboard_reports', 'staff_accounts', 'location_management']),
            'hr_manager' => self::permissionsForModules(['employees', 'attendance', 'leave_management', 'payroll', 'training_sessions', 'calendar_holidays', 'staff_accounts']),
            'hr', 'hr_staff' => self::permissionsForModules(['employees', 'attendance', 'leave_management', 'payroll', 'training_sessions', 'calendar_holidays']),
            'finance' => self::permissionsForModules(['finance', 'finance_accounting', 'finance_receivables', 'finance_payables', 'finance_payroll']),
            'frontdesk' => self::permissionsForModules(['frontdesk', 'frontdesk_memberships', 'frontdesk_announcements']),
            'employee' => self::mandatoryStaffPermissionNames(),
            default => [],
        };
    }

    public static function rolePermissionMap(): array
    {
        return [
            'employee' => array_values(array_unique(array_merge(self::mandatoryStaffPermissionNames(), ['training_sessions_view']))),
            'frontdesk' => self::permissionsForModules(['frontdesk', 'frontdesk_memberships', 'frontdesk_announcements']),
            'finance' => self::permissionsForModules(['finance', 'finance_accounting', 'finance_receivables', 'finance_payables', 'finance_payroll']),
            'hr' => self::permissionsForRole('hr'),
            'hr_manager' => self::permissionsForRole('hr_manager'),
            'manager' => self::permissionsForRole('manager'),
        ];
    }

    public static function permissionsForModules(array $moduleKeys): array
    {
        $permissions = [];

        foreach ($moduleKeys as $moduleKey) {
            $normalizedKey = strtolower(trim((string) $moduleKey));
            foreach (self::ACTIONS as $action) {
                $permissions[] = self::buildPermissionName($normalizedKey, $action['key']);
            }
        }

        return array_values(array_unique($permissions));
    }

    public static function buildPermissionName(string $moduleKey, string $actionKey): string
    {
        return strtolower(trim($moduleKey)) . '_' . strtolower(trim($actionKey));
    }

    public static function expandApproveRejectToFullAccess(array $permissionNames): array
    {
        $expanded = [];

        foreach ($permissionNames as $permissionName) {
            $normalized = strtolower(trim((string) $permissionName));
            if ($normalized === '') {
                continue;
            }

            $expanded[] = $normalized;

            if (str_ends_with($normalized, '_approve_reject')) {
                $moduleKey = substr($normalized, 0, -strlen('_approve_reject'));
                if ($moduleKey !== '') {
                    $expanded[] = self::buildPermissionName($moduleKey, 'full_access');
                }
            }
        }

        return array_values(array_unique($expanded));
    }
}
