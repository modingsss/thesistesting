<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Support\RbacPermissionCatalog;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RolePermissionController extends Controller
{
    /**
     * Get all available roles
     */
    public function getAllRoles(): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can manage roles.',
            ], 403);
        }

        $roles = Role::where('name', '!=', 'admin')
            ->where('guard_name', RbacPermissionCatalog::guardName())
            ->with('permissions')
            ->get();

        return response()->json([
            'roles' => $roles,
        ]);
    }

    /**
     * Get all available permissions
     */
    public function getAllPermissions(): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can manage permissions.',
            ], 403);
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

        return response()->json([
            'permissions' => $permissions,
        ]);
    }

    /**
     * Get specific role with all its permissions
     */
    public function getRole($roleId): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can view role details.',
            ], 403);
        }

        $role = Role::with('permissions')->findOrFail($roleId);

        return response()->json([
            'role' => $role,
        ]);
    }

    /**
     * Get all permissions for a specific role
     */
    public function getRolePermissions($roleId): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can view role permissions.',
            ], 403);
        }

        $role = Role::findOrFail($roleId);
        $permissions = $role->permissions;

        return response()->json([
            'role' => $role->name,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Get all users with specific role
     */
    public function getUsersByRole($roleName): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can view users by role.',
            ], 403);
        }

        $users = User::role($roleName)
            ->select('id', 'first_name', 'middle_name', 'last_name', 'email', 'status', 'created_at')
            ->get();

        return response()->json([
            'role' => $roleName,
            'users' => $users,
            'total' => $users->count(),
        ]);
    }

    /**
     * Get all permissions for a specific user
     */
    public function getUserPermissions($userId): JsonResponse
    {
        $user = User::findOrFail($userId);

        // Check access
        if (!$this->canManageUser($user)) {
            return response()->json([
                'message' => 'Access denied.',
            ], 403);
        }

        $permissions = $user->permissions()
            ->orderBy('name')
            ->get();

        $roles = $user->roles;

        return response()->json([
            'user_id' => $user->id,
            'user_name' => $user->full_name,
            'roles' => $roles,
            'direct_permissions' => $permissions,
            'all_permissions' => $user->getAllPermissions(),
        ]);
    }

    /**
     * Assign role to user
     */
    public function assignRoleToUser(Request $request, $userId): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can assign roles.',
            ], 403);
        }

        $request->validate([
            'role' => 'required|string|exists:roles,name',
        ]);

        $user = User::findOrFail($userId);

        // Check access
        if (!$this->canManageUser($user)) {
            return response()->json([
                'message' => 'Access denied.',
            ], 403);
        }

        // Remove all roles first
        $user->syncRoles([]);

        // Assign new role
        $user->assignRole($request->role);

        return response()->json([
            'message' => 'Role assigned successfully.',
            'user' => $user,
            'roles' => $user->roles,
        ]);
    }

    /**
     * Sync permissions for a user (replace existing with new ones)
     */
    public function syncUserPermissions(Request $request, $userId): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can update permissions.',
            ], 403);
        }

        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $user = User::findOrFail($userId);

        // Check access
        if (!$this->canManageUser($user)) {
            return response()->json([
                'message' => 'Access denied.',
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
            'message' => 'Permissions updated successfully.',
            'user' => $user,
            'permissions' => $user->getAllPermissions(),
        ]);
    }

    /**
     * Grant permission to user directly
     */
    public function grantPermissionToUser(Request $request, $userId): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can grant permissions.',
            ], 403);
        }

        $request->validate([
            'permission' => 'required|string|exists:permissions,name',
        ]);

        $user = User::findOrFail($userId);

        if (!$this->canManageUser($user)) {
            return response()->json([
                'message' => 'Access denied.',
            ], 403);
        }

        $permissionsToGrant = RbacPermissionCatalog::expandApproveRejectToFullAccess([$request->permission]);
        $user->givePermissionTo($permissionsToGrant);

        return response()->json([
            'message' => 'Permission granted successfully.',
        ]);
    }

    /**
     * Revoke permission from user
     */
    public function revokePermissionFromUser(Request $request, $userId): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can revoke permissions.',
            ], 403);
        }

        $request->validate([
            'permission' => 'required|string|exists:permissions,name',
        ]);

        $user = User::findOrFail($userId);

        if (!$this->canManageUser($user)) {
            return response()->json([
                'message' => 'Access denied.',
            ], 403);
        }

        $user->revokePermissionTo($request->permission);

        return response()->json([
            'message' => 'Permission revoked successfully.',
        ]);
    }

    /**
     * Get permissions available for a specific role
     * Useful for owner UI to show what permissions can be assigned
     */
    public function getAvailablePermissionsForRole($roleName): JsonResponse
    {
        if (!$this->canManageRoles()) {
            return response()->json([
                'message' => 'Access denied. Only admins and owners can view role permission templates.',
            ], 403);
        }

        /** @var Role $role */
        $role = Role::where('name', $roleName)
            ->where('guard_name', RbacPermissionCatalog::guardName())
            ->firstOrFail();

        foreach (RbacPermissionCatalog::allPermissionNames() as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => RbacPermissionCatalog::guardName(),
            ]);
        }

        $allPermissions = Permission::query()
            ->whereIn('name', RbacPermissionCatalog::allPermissionNames())
            ->where('guard_name', RbacPermissionCatalog::guardName())
            ->orderBy('name')
            ->get();

        $rolePermissions = $role->permissions()->pluck('id')->toArray();

        return response()->json([
            'role' => $roleName,
            'available_permissions' => $allPermissions,
            'assigned_permission_ids' => $rolePermissions,
        ]);
    }

    /**
     * ================================
     * HELPER METHODS
     * ================================
     */

    /**
     * Check if current user can manage roles
     */
    private function canManageRoles()
    {
        if (!auth()->check()) {
            return false;
        }

        $user = auth()->user();
        return $user->isAdmin() || $user->isOwner();
    }

    /**
     * Check if current user can manage specific user
     */
    private function canManageUser($targetUser)
    {
        if (!auth()->check()) {
            return false;
        }

        $currentUser = auth()->user();

        // Admin can manage anyone
        if ($currentUser->isAdmin()) {
            return true;
        }

        // Owner can manage users in their training center
        if ($currentUser->isOwner()) {
            return $targetUser->training_center_id === $currentUser->trainingCenter->id;
        }

        // Human Resources managers can manage Human Resources staff in their training center
        if ($currentUser->isHRManager()) {
            return $targetUser->training_center_id === $currentUser->training_center_id
                && ($targetUser->hasRole('hr') || $targetUser->hasRole('employee'));
        }

        return false;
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
}
