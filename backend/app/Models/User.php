<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Collection;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Permission;
use App\Models\TrainingCenter;
use App\Models\MemberDocument;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    use HasApiTokens, HasFactory, Notifiable, HasRoles {
        getAllPermissions as protected spatieGetAllPermissions;
    }

    private ?array $cachedPermissionNames = null;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'sex',
        'date_of_birth',
        'contact_number',
        'emergency_contact_name',
        'emergency_contact_number',
        'valid_id_path',
        'rejection_reason',
        'email',
        'password',
        'password_changed_at',
        'is_admin',
        'role',
        'training_center_id',
        'created_by_user_id',
        'otp_code',
        'otp_expires_at',
        'is_verified',
        'phone',
        'position',
        'department',
        'salary',
        'hire_date',
        'status',
        'member_preferences',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'date_of_birth' => 'date',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_verified' => 'boolean',
            'member_preferences' => 'array',
        ];
    }

    // IMPORTANT: Add both 'name' and 'full_name' for compatibility
    protected $appends = ['name', 'full_name', 'assigned_roles'];

    /**
     * Get full name attribute (existing)
     */
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    /**
     * Get name attribute (alias for full_name - for compatibility)
     * This fixes the AdminDashboard owner name issue
     */
    public function getNameAttribute()
    {
        return $this->full_name;
    }

    /**
     * Get assigned roles (via Spatie permission)
     */
    public function getAssignedRolesAttribute()
    {
        return $this->getRoleNames()->toArray();
    }

    /**
     * Training center owned by the user (for owners)
     */
    public function trainingCenter()
    {
        return $this->hasOne(TrainingCenter::class, 'user_id');
    }

    /**
     * Member documents (for members)
     */
    public function memberDocuments()
    {
        return $this->hasMany(MemberDocument::class);
    }

    /**
     * User settings
     */
    public function settings()
    {
        return $this->hasOne(UserSettings::class);
    }

    /**
     * Active sessions for this user
     */
    public function activeSessions()
    {
        return $this->hasMany(ActiveSession::class);
    }

    /**
     * Training center the user belongs to (for HR/employees)
     */
    public function belongsToTrainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class, 'training_center_id');
    }

    /**
     * =========================================
     * ROLE HELPER METHODS
     * =========================================
     */

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin' || $this->is_admin === true;
    }

    /**
     * Check if user is owner
     */
    public function isOwner()
    {
        return $this->role === 'owner' || $this->hasRole('owner');
    }

    /**
     * Check if user is HR
     */
    public function isHR()
    {
        return $this->role === 'hr'
            || $this->role === 'hr_staff'
            || $this->hasRole('hr')
            || $this->hasRole('hr_staff')
            || $this->hasAnyPermissionPrefix([
                'employees',
                'attendance',
                'leave_management',
                'payroll',
                'training_sessions',
                'calendar_holidays',
            ]);
    }

    /**
     * Strict RBAC mode for internally created staff: evaluate permissions from
     * directly assigned permission records only, not inherited role bundles.
     */
    public function getAllPermissions(): Collection
    {
        if ($this->isInternallyCreatedStaff()) {
            $directPermissions = $this->permissions()->get();

            $customRoleNames = $this->roles()
                ->pluck('name')
                ->filter(static fn ($name) => str_starts_with(strtolower((string) $name), 'tc_'))
                ->values()
                ->toArray();

            if (empty($customRoleNames)) {
                return $directPermissions;
            }

            $rolePermissions = Permission::query()
                ->whereHas('roles', function ($query) use ($customRoleNames) {
                    $query->whereIn('name', $customRoleNames);
                })
                ->get();

            return $directPermissions
                ->merge($rolePermissions)
                ->unique('id')
                ->values();
        }

        return $this->spatieGetAllPermissions();
    }

    /**
    * Check if user is Human Resources staff
     */
    public function isHRStaff()
    {
        return $this->role === 'hr_staff'
            || $this->hasRole('hr_staff')
            || $this->hasAnyPermissionPrefix([
                'employees',
                'attendance',
                'leave_management',
                'payroll',
                'training_sessions',
            ]);
    }

    /**
    * Check if user is Human Resources manager
     */
    public function isHRManager()
    {
        return $this->role === 'hr_manager'
            || $this->hasRole('hr_manager')
            || $this->hasAnyPermissionPrefix(['staff_accounts']);
    }

    /**
     * Check if user is manager
     */
    public function isManager()
    {
        return $this->role === 'manager'
            || $this->hasRole('manager')
            || $this->hasAnyPermissionPrefix([
                'dashboard_reports',
                'location_management',
                'staff_accounts',
            ]);
    }

    /**
     * Check if user is employee
     */
    public function isEmployee()
    {
        return $this->role === 'employee'
            || $this->hasRole('employee')
            || $this->isInternallyCreatedStaff();
    }

    /**
     * Check if user is member
     */
    public function isMember()
    {
        return $this->role === 'member' || $this->hasRole('member');
    }


    /**
     * Check if user is frontdesk
     */
    public function isFrontdesk()
    {
        return $this->role === 'frontdesk'
            || $this->hasRole('frontdesk')
            || $this->hasAnyPermissionPrefix(['frontdesk']);
    }

    /**
     * Check if user is finance
     */
    public function isFinance()
    {
        return $this->role === 'finance'
            || $this->hasRole('finance')
            || $this->hasAnyPermissionPrefix(['finance']);
    }

    /**
     * Check if user can mark attendance (Employee or HR)
     */
    public function canMarkAttendance()
    {
        return $this->isEmployee()
            || $this->isHR()
            || $this->isHRManager()
            || $this->isManager()
            || $this->isFinance()
            || $this->hasAnyPermissionPrefix(['attendance']);
    }

    /**
     * Check if user can manage HR (HR or Owner in read-only mode)
     */
    public function canViewHR()
    {
        return $this->isOwner()
            || $this->isHR()
            || $this->isManager()
            || $this->isHRManager()
            || $this->hasAnyPermissionPrefix([
                'employees',
                'attendance',
                'leave_management',
                'payroll',
                'training_sessions',
                'staff_accounts',
            ]);
    }

    /**
     * Check if user can perform HR actions (not just view)
     */
    public function canManageHR()
    {
        return $this->isHR()
            || $this->isHRManager()
            || $this->isManager()
            || $this->hasAnyPermissionName([
                'employees_manage',
                'employees_approve_reject',
                'employees_full_access',
                'attendance_manage',
                'attendance_approve_reject',
                'attendance_full_access',
                'leave_management_manage',
                'leave_management_approve_reject',
                'leave_management_full_access',
                'payroll_manage',
                'payroll_approve_reject',
                'payroll_full_access',
                'training_sessions_manage',
                'training_sessions_approve_reject',
                'training_sessions_full_access',
                'staff_accounts_manage',
                'staff_accounts_approve_reject',
                'staff_accounts_full_access',
            ]);
    }

    private function hasAnyPermissionPrefix(array $prefixes): bool
    {
        $permissionNames = $this->getPermissionNamesLower();

        if (empty($permissionNames)) {
            return false;
        }

        foreach ($permissionNames as $permissionName) {
            foreach ($prefixes as $prefix) {
                $normalizedPrefix = strtolower(trim((string) $prefix));
                if ($normalizedPrefix !== '' && str_starts_with($permissionName, $normalizedPrefix . '_')) {
                    return true;
                }
            }
        }

        return false;
    }

    private function hasAnyPermissionName(array $permissionNames): bool
    {
        $available = $this->getPermissionNamesLower();

        if (empty($available)) {
            return false;
        }

        $set = array_flip($available);
        foreach ($permissionNames as $permissionName) {
            $normalized = strtolower(trim((string) $permissionName));
            if ($normalized !== '' && isset($set[$normalized])) {
                return true;
            }
        }

        return false;
    }

    private function getPermissionNamesLower(): array
    {
        if (is_array($this->cachedPermissionNames)) {
            return $this->cachedPermissionNames;
        }

        if (!method_exists($this, 'getAllPermissions')) {
            $this->cachedPermissionNames = [];
            return $this->cachedPermissionNames;
        }

        $this->cachedPermissionNames = $this->getAllPermissions()
            ->pluck('name')
            ->map(static fn ($name) => strtolower((string) $name))
            ->filter(static fn ($name) => $name !== '')
            ->values()
            ->all();

        return $this->cachedPermissionNames;
    }

    private function isInternallyCreatedStaff(): bool
    {
        if ((bool) $this->is_admin) {
            return false;
        }

        $role = strtolower((string) ($this->role ?? ''));
        if (in_array($role, ['admin', 'owner', 'member'], true)) {
            return false;
        }

        return (int) ($this->created_by_user_id ?? 0) > 0;
    }
}