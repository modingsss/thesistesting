<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TrainingCenter;
use App\Models\HrEmployee;
use App\Models\TrainingCenterRoleProfile;
use App\Notifications\StaffWelcomeNotification;
use App\Support\GeneratedPassword;
use App\Support\RbacPermissionCatalog;
use App\Support\StaffDirectoryOptions;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class UserManagementController extends Controller
{
    /**
     * =========================================
     * CREATE USER WITH ROLE & PERMISSIONS (OWNER)
     * =========================================
     * Owner can create users and assign them specific permissions via checkboxes
     */
    public function createUserWithPermissions(Request $request): JsonResponse
    {
        if (!$request->user()->isOwner()) {
            return response()->json([
                'message' => 'Access denied. Only training center owners can create users.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|regex:/[A-Z]/',
            'role' => 'required|string|in:hr_manager,hr,hr_staff,manager,frontdesk,finance',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'salary' => 'required|numeric|min:0',
            'hire_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($response = $this->validateDepartmentPositionSelection($request->department, $request->position)) {
            return $response;
        }

        // Get owner's training center
        $trainingCenter = $request->user()->trainingCenter;

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'You must have a training center to create users.',
            ], 400);
        }

        $selectedRole = strtolower((string) $request->role);
        $primaryRole = $selectedRole;
        $rolesToAssign = $this->expandRoleAliases([$selectedRole]);

        // Create the user
        $hireDate = $request->hire_date ? Carbon::parse($request->hire_date)->toDateString() : Carbon::today()->toDateString();

        $newUser = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $primaryRole,
            'is_admin' => false,
            'is_verified' => true,
            'email_verified_at' => Carbon::now(),
            'training_center_id' => $trainingCenter->id,
            'created_by_user_id' => $request->user()->id,
            'phone' => $request->phone,
            'department' => $request->department,
            'position' => $request->position,
            'salary' => $request->salary,
            'hire_date' => $hireDate,
            'status' => $request->status ?? 'active',
        ]);

        // Assign role and compatibility aliases.
        foreach ($rolesToAssign as $roleName) {
            if (Role::where('name', $roleName)->exists() && !$newUser->hasRole($roleName)) {
                $newUser->assignRole($roleName);
            }
        }

        // Assign specific permissions via checkboxes and keep baseline access for staff.
        $permissionNames = [];
        if ($request->has('permissions') && is_array($request->permissions)) {
            $permissionIds = $request->permissions;
            $permissionNames = Permission::whereIn('id', $permissionIds)
                ->pluck('name')
                ->toArray();
        }
        $permissionNames = RbacPermissionCatalog::expandApproveRejectToFullAccess($permissionNames);
        $permissionNames = array_values(array_unique(array_merge($permissionNames, $this->getMandatoryStaffPermissionNames())));
        $newUser->syncPermissions($permissionNames);

        // Create employee directory record for all staff accounts.
        HrEmployee::updateOrCreate(
            [
                'training_center_id' => $trainingCenter->id,
                'email' => $newUser->email,
            ],
            [
                'name' => trim($newUser->first_name . ' ' . ($newUser->middle_name ? $newUser->middle_name . ' ' : '') . $newUser->last_name),
                'phone' => $newUser->phone,
                'department' => $newUser->department ?? 'General',
                'position' => $newUser->position ?? 'Staff',
                'salary' => $newUser->salary ?? 0,
                'hire_date' => $hireDate,
                'status' => $newUser->status ?? 'active',
            ]
        );

        return response()->json([
            'message' => 'User created successfully!',
            'user' => $newUser->load('roles', 'permissions'),
        ], 201);
    }

    /**
     * =========================================
     * GET AVAILABLE PERMISSIONS FOR A ROLE
     * =========================================
     * Used in frontend to show checkboxes based on selected role
     */
    public function getAvailablePermissionsForRole($roleName): JsonResponse
    {
        $availableRoles = ['hr_manager', 'hr', 'hr_staff', 'manager', 'frontdesk', 'finance', 'employee'];

        if (!in_array($roleName, $availableRoles)) {
            return response()->json([
                'message' => 'Invalid role name.',
            ], 400);
        }

        foreach (RbacPermissionCatalog::allPermissionNames() as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => RbacPermissionCatalog::guardName(),
            ]);
        }

        $permissions = Permission::query()
            ->whereIn('name', RbacPermissionCatalog::allPermissionNames())
            ->where('guard_name', RbacPermissionCatalog::guardName())
            ->orderBy('name')
            ->get();

        // Group permissions by category (based on permission name prefix)
        $groupedPermissions = [];
        foreach ($permissions as $permission) {
            $category = $this->getCategoryFromPermissionName($permission->name);
            if (!isset($groupedPermissions[$category])) {
                $groupedPermissions[$category] = [];
            }
            $groupedPermissions[$category][] = $permission;
        }

        return response()->json([
            'role' => $roleName,
            'permissions' => $groupedPermissions,
            'total' => count($permissions),
        ]);
    }

    /**
     * =========================================
     * UPDATE USER PERMISSIONS (OWNER)
     * =========================================
     * Owner can modify permissions for their users
     */
    public function updateUserPermissions(Request $request, $userId): JsonResponse
    {
        $request->user()->authorizeRoles('owner');

        $validator = Validator::make($request->all(), [
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($response = $this->validateDepartmentPositionSelection($request->department, $request->position)) {
            return $response;
        }

        $user = User::findOrFail($userId);

        // Verify ownership
        $currentUser = $request->user();
        if ($user->training_center_id !== $currentUser->trainingCenter->id) {
            return response()->json([
                'message' => 'Access denied. You can only manage users in your training center.',
            ], 403);
        }

        // Get permission names from IDs
        $permissionIds = $request->permissions;
        $permissions = Permission::whereIn('id', $permissionIds)
            ->pluck('name')
            ->toArray();

        $permissions = RbacPermissionCatalog::expandApproveRejectToFullAccess($permissions);

        if ($this->shouldApplyMandatoryStaffPermissions($user)) {
            $permissions = array_values(array_unique(array_merge($permissions, $this->getMandatoryStaffPermissionNames())));
        }

        // Sync permissions
        $user->syncPermissions($permissions);

        return response()->json([
            'message' => 'User permissions updated successfully!',
            'user' => $user->load('roles', 'permissions'),
        ]);
    }

    /**
     * =========================================
     * GET USER DETAILS WITH PERMISSIONS
     * =========================================
     */
    public function getUserWithPermissions($userId): JsonResponse
    {
        $user = User::with('roles', 'permissions')->findOrFail($userId);

        // Check if current user can view this user
        $currentUser = auth()->user();
        if (!$currentUser->isAdmin() && !$currentUser->isOwner()) {
            return response()->json([
                'message' => 'Access denied.',
            ], 403);
        }

        if ($currentUser->isOwner() && $user->training_center_id !== $currentUser->trainingCenter->id) {
            return response()->json([
                'message' => 'Access denied. User is from another training center.',
            ], 403);
        }

        return response()->json([
            'user' => $user,
            'roles' => $user->roles,
            'permissions' => $user->permissions,
        ]);
    }

    /**
     * =========================================
     * LIST USERS IN TRAINING CENTER WITH THEIR PERMISSIONS
     * =========================================
     */
    public function getUsersWithPermissions(Request $request): JsonResponse
    {
        if (!$request->user()->isOwner()) {
            return response()->json([
                'message' => 'Access denied.',
            ], 403);
        }

        $trainingCenter = $request->user()->trainingCenter;

        $users = User::where('training_center_id', $trainingCenter->id)
            ->where('role', '!=', 'owner')
            ->with(['roles', 'permissions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'training_center_id' => $trainingCenter->id,
            'users' => $users,
            'total' => $users->count(),
        ]);
    }

    /**
     * =========================================
    * CREATE STAFF ACCOUNT WITH ROLES
     * =========================================
    * Authorized users can create staff accounts and assign them multiple roles via checkboxes
     * Password is auto-generated and returned to owner. User must change on first login.
     */
    public function createWithRoles(Request $request): JsonResponse
    {
        // Direct role+permission account creation is owner-controlled.
        // Non-owner creators must use saved owner-defined role profiles.
        if (!$request->user()->isOwner()) {
            return response()->json([
                'message' => 'Access denied. Only training center owners can create accounts with direct role and permission selection. Use saved role profiles for staff-created accounts.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'sex' => 'required|string|in:male,female',
            'roles' => 'required|array|min:1',
            'roles.*' => 'string|max:100',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'salary' => 'required|numeric|min:0',
            'hire_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        // Enforce role-based creation hierarchy
        $requestedRoles = array_values(array_unique(array_map(
            fn ($role) => $this->normalizeRoleName($role),
            $request->input('roles', [])
        )));

        $invalidRoles = array_values(array_filter($requestedRoles, function ($role) {
            if ($role === '') {
                return true;
            }

            if ($this->isReservedRoleName($role)) {
                return true;
            }

            return preg_match('/^[a-z0-9_]{2,50}$/', $role) !== 1;
        }));

        if (!empty($invalidRoles)) {
            return response()->json([
                'message' => 'Some role names are invalid or reserved.',
                'errors' => [
                    'roles' => ['Invalid roles: ' . implode(', ', $invalidRoles)],
                ],
            ], 422);
        }

        // Resolve acting training center for owner or assigned staff account.
        $trainingCenter = $this->resolveActingTrainingCenter($request->user());

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'No training center found for this account.',
            ], 400);
        }

        // Checkbox roles determine the primary dashboard when explicitly chosen.
        $roles = array_values(array_unique(array_map(
            fn ($role) => $this->normalizeRoleName($role),
            $request->input('roles', [])
        )));

        $primaryRole = $this->resolvePrimaryRoleFromSelection($request->department, $roles);

        // Checkbox roles are additional access roles.
        if (!in_array($primaryRole, $roles, true)) {
            $roles[] = $primaryRole;
        }
        $roles = $this->expandRoleAliases($roles);

        // Dynamically create roles that are not yet in DB.
        $guardName = config('auth.defaults.guard', 'web');
        foreach ($roles as $roleName) {
            if ($this->isReservedRoleName($roleName)) {
                continue;
            }

            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => $guardName,
            ]);
        }

        try {
            // Generate a random password for the new account
            $generatedPassword = GeneratedPassword::make();

            $newUser = DB::transaction(function () use ($request, $generatedPassword, $primaryRole, $trainingCenter, $roles) {
                // Create the user
                $createdUser = User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'sex' => strtolower((string) $request->sex),
                    'password' => Hash::make($generatedPassword),
                    'role' => $primaryRole,
                    'is_admin' => false,
                    'is_verified' => true,
                    'email_verified_at' => Carbon::now(),
                    'training_center_id' => $trainingCenter->id,
                    'created_by_user_id' => $request->user()->id,
                    'position' => $request->position,
                    'department' => $request->department,
                    'salary' => $request->salary,
                    'status' => $request->status ?? 'active',
                    // password_changed_at remains NULL to indicate first login
                ]);

                $selectedPermissionNames = [];
                if ($request->has('permissions') && is_array($request->permissions)) {
                    $selectedPermissionNames = Permission::whereIn('id', $request->permissions)
                        ->pluck('name')
                        ->toArray();
                }
                $selectedPermissionNames = RbacPermissionCatalog::expandApproveRejectToFullAccess($selectedPermissionNames);
                $permissionNames = $selectedPermissionNames;
                $permissionNames = array_values(array_unique(array_merge($permissionNames, $this->getMandatoryStaffPermissionNames())));

                // Translate selected module permissions into minimal route-capable roles.
                $derivedRoles = $this->deriveSystemRolesFromPermissions($selectedPermissionNames);
                $rolesToAssign = $this->expandRoleAliases(array_merge($roles, $derivedRoles, ['employee']));

                foreach ($rolesToAssign as $role) {
                    if (!$createdUser->hasRole($role)) {
                        $createdUser->assignRole($role);
                    }
                }

                $createdUser->syncPermissions($permissionNames);

                // Create HR employee record for ALL staff members (not just HR roles)
                // This ensures all staff appear in the HR/employee directory.
                HrEmployee::updateOrCreate(
                    [
                        'training_center_id' => $trainingCenter->id,
                        'email' => $createdUser->email,
                    ],
                    [
                        'name' => trim($createdUser->first_name . ' ' . $createdUser->last_name),
                        'phone' => $createdUser->phone ?? '',
                        'department' => $createdUser->department ?? 'General',
                        'position' => $createdUser->position ?? 'Staff',
                        'salary' => $createdUser->salary ?? 0,
                        'hire_date' => $request->hire_date ? Carbon::parse($request->hire_date)->toDateString() : Carbon::today()->toDateString(),
                        'status' => $createdUser->status ?? 'active',
                    ]
                );

                return $createdUser;
            });

            // Send welcome email with temporary password — never expose it in the API response.
            $centerName = $trainingCenter->center_name ?? 'the training center';
            try {
                $newUser->notify(new StaffWelcomeNotification($generatedPassword, $centerName));
            } catch (\Exception $mailEx) {
                \Log::warning('StaffWelcomeNotification failed to send', [
                    'user_id' => $newUser->id,
                    'email'   => $newUser->email,
                    'error'   => $mailEx->getMessage(),
                ]);
            }

            return response()->json([
                'message' => 'Staff account created successfully! A welcome email with login credentials has been sent.',
                'user' => $newUser->load('roles'),
            ], 201);
        } catch (\Exception $e) {
            \Log::error('createWithRoles failed', [
                'user_id' => $request->user()?->id,
                'email' => $request->email,
                'department' => $request->department,
                'roles' => $roles,
                'primary_role' => $primaryRole,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to create staff account.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * =========================================
    * GET DEPARTMENT PERMISSION MATRIX
     * =========================================
     * Returns permission IDs for access/view/edit/delete grouped by department.
     */
    public function getDepartmentPermissionMatrix(Request $request): JsonResponse
    {
        if (!$this->canManageTrainingCenterRoleProfiles($request->user())) {
            return response()->json([
                'message' => 'Access denied. You do not have permission to view department permissions.',
            ], 403);
        }

        return response()->json([
            'departments' => $this->buildDepartmentPermissionMatrix(),
        ]);
    }

    /**
     * =========================================
     * SAVE OR UPDATE TRAINING CENTER ROLE PROFILE (OWNER)
     * =========================================
     */
    public function saveTrainingCenterRoleProfile(Request $request): JsonResponse
    {
        if (!$request->user()->isOwner()) {
            return response()->json([
                'message' => 'Access denied. Only training center owners can save role profiles.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'role_name' => 'required|string|max:100',
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'exists:permissions,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $trainingCenter = $request->user()->trainingCenter;

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'You must have a training center to save role profiles.',
            ], 400);
        }

        $normalizedRoleKey = $this->normalizeRoleName($request->input('role_name'));
        if ($normalizedRoleKey === '' || preg_match('/^[a-z0-9_]{2,50}$/', $normalizedRoleKey) !== 1 || $this->isReservedRoleName($normalizedRoleKey)) {
            return response()->json([
                'errors' => [
                    'role_name' => ['Role name must be 2-50 characters using lowercase letters, numbers, or underscore and must not be reserved.'],
                ],
            ], 422);
        }

        $systemRoleName = sprintf('tc_%d_%s', $trainingCenter->id, $normalizedRoleKey);
        $permissionNames = Permission::whereIn('id', $request->input('permissions', []))
            ->pluck('name')
            ->toArray();
        $permissionNames = RbacPermissionCatalog::expandApproveRejectToFullAccess($permissionNames);

        DB::transaction(function () use ($request, $trainingCenter, $normalizedRoleKey, $systemRoleName, $permissionNames) {
            $role = Role::firstOrCreate([
                'name' => $systemRoleName,
                'guard_name' => RbacPermissionCatalog::guardName(),
            ]);

            $role->syncPermissions($permissionNames);

            TrainingCenterRoleProfile::updateOrCreate(
                [
                    'training_center_id' => $trainingCenter->id,
                    'role_key' => $normalizedRoleKey,
                ],
                [
                    'created_by_user_id' => $request->user()->id,
                    'role_name' => trim((string) $request->input('role_name')),
                    'spatie_role_name' => $systemRoleName,
                    'is_archived' => false,
                ]
            );
        });

        return response()->json([
            'message' => 'Role profile saved successfully.',
        ], 201);
    }

    /**
     * =========================================
     * LIST TRAINING CENTER ROLE PROFILES
     * =========================================
     */
    public function listTrainingCenterRoleProfiles(Request $request): JsonResponse
    {
        if (!$this->canManageTrainingCenterRoleProfiles($request->user())) {
            return response()->json([
                'message' => 'Access denied. You do not have permission to view saved role profiles.',
            ], 403);
        }

        $trainingCenter = $this->resolveActingTrainingCenter($request->user());
        if (!$trainingCenter) {
            return response()->json([
                'message' => 'No training center found for this account.',
            ], 400);
        }

        $includeArchived = $request->boolean('include_archived', false);

        $profiles = TrainingCenterRoleProfile::where('training_center_id', $trainingCenter->id)
            ->when(!$includeArchived, fn ($query) => $query->where('is_archived', false))
            ->orderBy('role_name')
            ->get();

        $roleNames = $profiles->pluck('spatie_role_name')->filter()->values()->toArray();
        $roles = Role::with('permissions')
            ->whereIn('name', $roleNames)
            ->get()
            ->keyBy('name');

        $payload = $profiles->map(function (TrainingCenterRoleProfile $profile) use ($roles) {
            $role = $roles->get($profile->spatie_role_name);

            return [
                'id' => $profile->id,
                'role_name' => $profile->role_name,
                'role_key' => $profile->role_key,
                'spatie_role_name' => $profile->spatie_role_name,
                'is_archived' => (bool) $profile->is_archived,
                'permission_ids' => $role
                    ? $role->permissions->pluck('id')->values()->toArray()
                    : [],
                'permission_names' => $role
                    ? $role->permissions->pluck('name')->values()->toArray()
                    : [],
                'created_at' => $profile->created_at,
                'updated_at' => $profile->updated_at,
            ];
        })->values();

        return response()->json([
            'roles' => $payload,
        ]);
    }

    /**
     * =========================================
     * ARCHIVE TRAINING CENTER ROLE PROFILE
     * =========================================
     */
    public function archiveTrainingCenterRoleProfile(Request $request, int $roleProfileId): JsonResponse
    {
        if (!$request->user()->isOwner()) {
            return response()->json([
                'message' => 'Access denied. Only training center owners can archive role profiles.',
            ], 403);
        }

        $trainingCenter = $request->user()->trainingCenter;
        if (!$trainingCenter) {
            return response()->json([
                'message' => 'No training center found for this account.',
            ], 400);
        }

        $roleProfile = TrainingCenterRoleProfile::where('training_center_id', $trainingCenter->id)
            ->where('id', $roleProfileId)
            ->first();

        if (!$roleProfile) {
            return response()->json([
                'message' => 'Role profile not found.',
            ], 404);
        }

        $roleProfile->is_archived = true;
        $roleProfile->save();

        return response()->json([
            'message' => 'Role profile archived successfully.',
        ]);
    }

    /**
     * =========================================
     * CREATE ACCOUNT FROM SAVED ROLE PROFILE
     * =========================================
     */
    public function createAccountFromSavedRole(Request $request): JsonResponse
    {
        if (!$this->canCreateStaffFromRoleProfiles($request->user())) {
            return response()->json([
                'message' => 'Access denied. You do not have permission to create staff accounts from saved roles.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'sex' => 'required|string|in:male,female',
            'phone' => 'nullable|string|max:20',
            'salary' => 'required|numeric|min:0',
            'role_profile_id' => 'required|integer',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $trainingCenter = $this->resolveActingTrainingCenter($request->user());
        if (!$trainingCenter) {
            return response()->json([
                'message' => 'No training center found for this account.',
            ], 400);
        }

        $roleProfile = TrainingCenterRoleProfile::where('training_center_id', $trainingCenter->id)
            ->where('id', $request->integer('role_profile_id'))
            ->where('is_archived', false)
            ->first();

        if (!$roleProfile) {
            return response()->json([
                'message' => 'Saved role profile not found or already archived.',
            ], 404);
        }

        $savedRole = null;
        if ($roleProfile->spatie_role_name) {
            $savedRole = Role::with('permissions')
                ->where('name', $roleProfile->spatie_role_name)
                ->first();
        }

        if (!$savedRole) {
            return response()->json([
                'message' => 'Saved role configuration is incomplete. Please update and save the role again.',
            ], 422);
        }

        $selectedPermissionNames = $savedRole->permissions->pluck('name')->toArray();
        $selectedPermissionNames = RbacPermissionCatalog::expandApproveRejectToFullAccess($selectedPermissionNames);
        $permissionNames = array_values(array_unique(array_merge($selectedPermissionNames, $this->getMandatoryStaffPermissionNames())));

        $primaryRole = $this->resolvePrimaryRoleFromPermissionNames($selectedPermissionNames, (string) $roleProfile->role_key);
        // Keep assigned roles scoped to the saved role profile + employee baseline
        // so unchecked modules do not leak through broad legacy/system roles.
        $rolesToAssign = $this->expandRoleAliases([$savedRole->name, 'employee']);

        try {
            $generatedPassword = GeneratedPassword::make();

            $newUser = DB::transaction(function () use ($request, $generatedPassword, $trainingCenter, $primaryRole, $rolesToAssign, $permissionNames) {
                $createdUser = User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'sex' => strtolower((string) $request->sex),
                    'password' => Hash::make($generatedPassword),
                    'role' => $primaryRole,
                    'is_admin' => false,
                    'is_verified' => true,
                    'email_verified_at' => Carbon::now(),
                    'training_center_id' => $trainingCenter->id,
                    'created_by_user_id' => $request->user()->id,
                    'phone' => $request->phone,
                    'position' => $request->position,
                    'department' => $request->department,
                    'salary' => $request->salary,
                    'status' => $request->status ?? 'active',
                ]);

                $guardName = RbacPermissionCatalog::guardName();
                foreach ($rolesToAssign as $roleName) {
                    if ($roleName === '') {
                        continue;
                    }

                    $roleModel = Role::where('name', $roleName)->first();
                    if (!$roleModel && !$this->isReservedRoleName($roleName)) {
                        $roleModel = Role::firstOrCreate([
                            'name' => $roleName,
                            'guard_name' => $guardName,
                        ]);
                    }

                    if ($roleModel && !$createdUser->hasRole($roleModel->name)) {
                        $createdUser->assignRole($roleModel->name);
                    }
                }

                $createdUser->syncPermissions($permissionNames);

                HrEmployee::updateOrCreate(
                    [
                        'training_center_id' => $trainingCenter->id,
                        'email' => $createdUser->email,
                    ],
                    [
                        'name' => trim($createdUser->first_name . ' ' . $createdUser->last_name),
                        'phone' => $createdUser->phone ?? '',
                        'department' => $createdUser->department ?? 'General',
                        'position' => $createdUser->position ?? 'Staff',
                        'salary' => $createdUser->salary ?? 0,
                        'hire_date' => Carbon::today()->toDateString(),
                        'status' => $createdUser->status ?? 'active',
                    ]
                );

                return $createdUser;
            });

            $centerName = $trainingCenter->center_name ?? 'the training center';
            try {
                $newUser->notify(new StaffWelcomeNotification($generatedPassword, $centerName));
            } catch (\Exception $mailEx) {
                \Log::warning('StaffWelcomeNotification failed to send for saved-role account creation', [
                    'user_id' => $newUser->id,
                    'email'   => $newUser->email,
                    'error'   => $mailEx->getMessage(),
                ]);
            }

            return response()->json([
                'message' => 'Staff account created from saved role successfully! A welcome email with login credentials has been sent.',
                'user' => $newUser->load('roles'),
            ], 201);
        } catch (\Exception $e) {
            \Log::error('createAccountFromSavedRole failed', [
                'actor_id' => $request->user()?->id,
                'role_profile_id' => $request->integer('role_profile_id'),
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to create account from saved role.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * =========================================
     * CHANGE PASSWORD ON FIRST LOGIN (USER)
     * =========================================
     * Eligible internally created accounts must change their password on first login.
     */
    public function changePasswordOnFirstLogin(Request $request): JsonResponse
    {
        $user = $request->user();
        
        \Log::info('Password change attempt', [
            'user_id' => $user?->id,
            'user_email' => $user?->email,
            'password_changed_at_before' => $user?->password_changed_at,
        ]);

        if (!$this->requiresFirstLoginPasswordChange($user)) {
            return response()->json([
                'message' => 'This account is not required to change password on first login.',
            ], 403);
        }

        // Check if password has already been changed
        if ($user->password_changed_at !== null) {
            return response()->json([
                'message' => 'Password has already been changed. Use standard password change if needed.',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|regex:/[A-Z]/',
            'password_confirmation' => 'required|string|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Verify current password
            if (!Hash::check($request->current_password, $user->password)) {
                \Log::warning('Current password incorrect', ['user_id' => $user->id]);
                return response()->json([
                    'message' => 'The current password is incorrect.',
                ], 401);
            }

            // Prevent using same password
            if (Hash::check($request->new_password, $user->password)) {
                \Log::warning('New password same as current', ['user_id' => $user->id]);
                return response()->json([
                    'message' => 'New password must be different from the current password.',
                ], 422);
            }

            // Update password and mark as changed
            \Log::info('Updating password', ['user_id' => $user->id]);
            $updateResult = $user->update([
                'password' => Hash::make($request->new_password),
                'password_changed_at' => \Carbon\Carbon::now(),
            ]);

            \Log::info('Password update result', [
                'user_id' => $user->id,
                'update_result' => $updateResult,
                'password_changed_at_after_update' => $user->password_changed_at,
            ]);

            // Refresh to get latest data
            $user->refresh();
            
            \Log::info('Password changed successfully', [
                'user_id' => $user->id,
                'password_changed_at_after_refresh' => $user->password_changed_at,
            ]);

            return response()->json([
                'message' => 'Password changed successfully!',
                'user' => $user,
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Password change exception', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Failed to change password.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * =========================================
     * HELPER METHODS
     * =========================================
     */

    private function requiresFirstLoginPasswordChange(User $user): bool
    {
        return !$user->is_admin
            && $user->created_by_user_id !== null
            && !in_array(strtolower((string) $user->role), ['owner', 'member'], true);
    }

     /**
      * Extract category from permission name.
      */
    private function getCategoryFromPermissionName($permissionName): string
    {
        $parts = explode('_', $permissionName);
        
        $categoryMap = [
            'view' => 'Dashboard & Viewing',
            'manage' => 'Management',
            'create' => 'Creation',
            'approve' => 'Approvals',
            'process' => 'Processing',
            'assign' => 'Assignment',
            'mark' => 'Marking',
            'check' => 'Checking',
            'export' => 'Exporting',
            'request' => 'Requests',
            'book' => 'Booking',
            'grant' => 'Permissions',
            'revoke' => 'Permissions',
        ];

        $action = $parts[0] ?? 'other';
        return $categoryMap[$action] ?? 'Other';
    }

    private function validateDepartmentPositionSelection($department, $position): ?JsonResponse
    {
        if (StaffDirectoryOptions::isValidCombination($department, $position)) {
            return null;
        }

        $errors = [];

        if ($position !== null && trim((string) $position) !== '' && ($department === null || trim((string) $department) === '')) {
            $errors['department'][] = 'Department is required when position is provided.';
        }

        if (!StaffDirectoryOptions::isValidDepartment($department)) {
            $errors['department'][] = 'Selected department is not allowed.';
        }

        if ($position !== null && trim((string) $position) !== '') {
            $errors['position'][] = 'Selected position is invalid for the selected department.';
        }

        return response()->json([
            'errors' => $errors,
        ], 422);
    }

    /**
     * Resolve a primary role from the selected department.
     * This controls the first dashboard seen after login.
     */
    private function resolvePrimaryRoleFromDepartment(?string $department): string
    {
        $normalized = strtolower(trim((string) $department));

        return match ($normalized) {
            'front desk' => 'frontdesk',
            'finance' => 'finance',
            'management' => 'manager',
            'human resources' => 'hr_staff',
            'training', 'operations' => 'employee',
            default => 'employee',
        };
    }

    /**
     * Resolve primary role from explicit role selection first, then department fallback.
     */
    private function resolvePrimaryRoleFromSelection(?string $department, array $selectedRoles): string
    {
        $normalizedRoles = array_map(static fn ($role) => strtolower((string) $role), $selectedRoles);

        if (in_array('hr_manager', $normalizedRoles, true)) {
            return 'hr_manager';
        }

        if (in_array('manager', $normalizedRoles, true)) {
            return 'manager';
        }

        if (in_array('finance', $normalizedRoles, true)) {
            return 'finance';
        }

        if (in_array('frontdesk', $normalizedRoles, true)) {
            return 'frontdesk';
        }

        if (in_array('hr_staff', $normalizedRoles, true) || in_array('hr', $normalizedRoles, true)) {
            return 'hr_staff';
        }

        if (!empty($normalizedRoles)) {
            return $normalizedRoles[0];
        }

        $departmentPrimaryRole = $this->resolvePrimaryRoleFromDepartment($department);

        // Primary role should follow selected department.
        // Exception: when creating in Human Resources with Human Resources Manager access selected.
        if ($departmentPrimaryRole === 'hr_staff' && in_array('hr_manager', $normalizedRoles, true)) {
            return 'hr_manager';
        }

        return $departmentPrimaryRole;
    }

    /**
     * Keep hr_staff working with existing hr-based checks/routes while supporting
     * hr_staff as a visible RBAC role in the UI.
     */
    private function expandRoleAliases(array $roles): array
    {
        $normalized = array_map(fn ($role) => $this->normalizeRoleName($role), $roles);

        return array_values(array_unique(array_filter($normalized)));
    }

    private function normalizeRoleName($role): string
    {
        $value = strtolower(trim((string) $role));
        $value = preg_replace('/[^a-z0-9]+/', '_', $value) ?? $value;
        $value = trim($value, '_');

        if ($value === 'front_desk') {
            return 'frontdesk';
        }

        if (in_array($value, ['human_resources_manager', 'human_resource_manager'], true)) {
            return 'hr_manager';
        }

        if (in_array($value, ['human_resources_staff', 'human_resource_staff'], true)) {
            return 'hr_staff';
        }

        return $value;
    }

    private function isReservedRoleName(string $role): bool
    {
        return in_array($role, ['admin', 'owner', 'member', 'member_applicant', 'platform_admin', 'super_admin'], true);
    }

    private function getMandatoryStaffPermissionNames(): array
    {
        $mandatory = RbacPermissionCatalog::mandatoryStaffPermissionNames();

        foreach ($mandatory as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => RbacPermissionCatalog::guardName(),
            ]);
        }

        return $mandatory;
    }

    private function shouldApplyMandatoryStaffPermissions(User $user): bool
    {
        $primaryRole = strtolower((string) ($user->role ?? ''));

        if ($primaryRole === 'owner' || $primaryRole === 'admin' || (bool) $user->is_admin) {
            return false;
        }

        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole('owner') || $user->hasRole('admin')) {
                return false;
            }
        }

        return true;
    }

    private function deriveSystemRolesFromPermissions(array $permissionNames): array
    {
        $roles = [];

        foreach ($permissionNames as $permissionName) {
            $name = strtolower((string) $permissionName);

            if (str_starts_with($name, 'finance_')) {
                $roles[] = 'finance';
            }

            if (str_starts_with($name, 'frontdesk_')) {
                $roles[] = 'frontdesk';
            }

            if (
                str_starts_with($name, 'employees_')
                || str_starts_with($name, 'leave_management_')
                || str_starts_with($name, 'payroll_')
            ) {
                $roles[] = 'hr_staff';
            }

            if (
                str_starts_with($name, 'dashboard_reports_')
                || str_starts_with($name, 'staff_accounts_')
                || str_starts_with($name, 'location_management_')
            ) {
                $roles[] = 'manager';
            }
        }

        return array_values(array_unique($roles));
    }

    private function resolvePrimaryRoleFromPermissionNames(array $permissionNames, string $fallbackRole = 'employee'): string
    {
        $derivedRoles = $this->deriveSystemRolesFromPermissions($permissionNames);

        if (in_array('hr_manager', $derivedRoles, true)) {
            return 'hr_manager';
        }

        if (in_array('manager', $derivedRoles, true)) {
            return 'manager';
        }

        if (in_array('finance', $derivedRoles, true)) {
            return 'finance';
        }

        if (in_array('frontdesk', $derivedRoles, true)) {
            return 'frontdesk';
        }

        if (in_array('hr_staff', $derivedRoles, true)) {
            return 'hr_staff';
        }

        $normalizedFallback = $this->normalizeRoleName($fallbackRole);
        if ($normalizedFallback !== '' && !$this->isReservedRoleName($normalizedFallback)) {
            return $normalizedFallback;
        }

        return 'employee';
    }

    private function canManageTrainingCenterRoleProfiles(User $user): bool
    {
        if ($user->isOwner()) {
            return true;
        }

        return $this->hasAnyPermissionWithPrefix($user, 'staff_accounts_')
            || $this->hasAnyPermissionWithPrefix($user, 'employees_');
    }

    private function canCreateStaffFromRoleProfiles(User $user): bool
    {
        if ($user->isOwner()) {
            return true;
        }

        return $this->hasAnyPermissionWithPrefix($user, 'staff_accounts_manage')
            || $this->hasAnyPermissionWithPrefix($user, 'staff_accounts_approve_reject')
            || $this->hasAnyPermissionWithPrefix($user, 'staff_accounts_full_access')
            || $this->hasAnyPermissionWithPrefix($user, 'employees_manage')
            || $this->hasAnyPermissionWithPrefix($user, 'employees_approve_reject')
            || $this->hasAnyPermissionWithPrefix($user, 'employees_full_access');
    }

    private function hasAnyPermissionWithPrefix(User $user, string $prefix): bool
    {
        if (!method_exists($user, 'getAllPermissions')) {
            return false;
        }

        $targetPrefix = strtolower($prefix);
        foreach ($user->getAllPermissions()->pluck('name')->toArray() as $permissionName) {
            if (str_starts_with(strtolower((string) $permissionName), $targetPrefix)) {
                return true;
            }
        }

        return false;
    }

    private function resolveActingTrainingCenter(User $user): ?TrainingCenter
    {
        if ($user->isOwner()) {
            return $user->trainingCenter;
        }

        if ($user->training_center_id) {
            return TrainingCenter::find($user->training_center_id);
        }

        return null;
    }

    private function buildDepartmentPermissionMatrix(): array
    {
        // Legacy endpoint name kept for compatibility.
        // The owner-facing matrix still exposes only the three assignable actions.
        foreach (RbacPermissionCatalog::allPermissionNames() as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => RbacPermissionCatalog::guardName(),
            ]);
        }

        $modules = RbacPermissionCatalog::matrixModules();
        $actions = RbacPermissionCatalog::matrixActions();
        $permissionsByName = Permission::query()
            ->whereIn('name', RbacPermissionCatalog::allPermissionNames())
            ->where('guard_name', RbacPermissionCatalog::guardName())
            ->get()
            ->keyBy('name');

        $result = [];
        foreach ($modules as $module) {
            $permissionsResult = [];
            foreach ($actions as $perm) {
                $permissionName = RbacPermissionCatalog::buildPermissionName($module['key'], $perm['key']);
                $permission = $permissionsByName->get($permissionName);
                $permissionsResult[] = [
                    'key'             => $perm['key'],
                    'label'           => $perm['label'],
                    'permission_name' => $permissionName,
                    'id'              => $permission?->id,
                ];
            }
            $result[] = [
                'key'         => $module['key'],
                'name'        => $module['name'],
                'location_key' => $module['location_key'] ?? null,
                'location_label' => $module['location_label'] ?? null,
                'permissions' => $permissionsResult,
            ];
        }

        return $result;
    }

    private function buildDepartmentPermissionName(string $department, string $action): string
    {
        return $this->slugifyDepartment($department) . '_' . strtolower(trim($action));
    }

    private function slugifyDepartment(string $department): string
    {
        $value = strtolower(trim($department));
        $value = preg_replace('/[^a-z0-9]+/', '_', $value) ?? $value;
        return trim($value, '_');
    }
}

