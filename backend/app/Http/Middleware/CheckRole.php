<?php

namespace App\Http\Middleware;

use App\Support\RbacPermissionCatalog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized. Please log in.',
            ], 401);
        }

        $requiredRoles = array_map(static fn ($role) => strtolower((string) $role), $roles);

        // Primary role column (legacy compatibility)
        $primaryRole = strtolower((string) ($user->role ?? ''));

        // Assigned RBAC roles (Spatie)
        $assignedRoles = [];
        if (method_exists($user, 'getRoleNames')) {
            $assignedRoles = array_map(
                static fn ($roleName) => strtolower((string) $roleName),
                $user->getRoleNames()->toArray()
            );
        }

        $effectiveRoles = array_values(array_unique(array_filter(array_merge([$primaryRole], $assignedRoles))));

        if ($this->shouldTreatAsEmployee($user) && !in_array('employee', $effectiveRoles, true)) {
            $effectiveRoles[] = 'employee';
        }

        // Check if any effective user role is in the allowed route roles.
        $hasAccess = count(array_intersect($effectiveRoles, $requiredRoles)) > 0;

        if (!$hasAccess && $this->hasPermissionBasedAccess($user, $requiredRoles)) {
            $hasAccess = true;
        }

        if (!$hasAccess) {
            return response()->json([
                'message' => 'Access denied. Insufficient permissions.',
                'required_roles' => $requiredRoles,
                'your_role' => $primaryRole,
                'your_effective_roles' => $effectiveRoles,
            ], 403);
        }

        return $next($request);
    }

    private function shouldTreatAsEmployee($user): bool
    {
        $primaryRole = strtolower((string) ($user->role ?? ''));

        if ((bool) ($user->is_admin ?? false)) {
            return false;
        }

        if (in_array($primaryRole, ['admin', 'owner', 'member'], true)) {
            return false;
        }

        return (int) ($user->created_by_user_id ?? 0) > 0;
    }

    private function hasPermissionBasedAccess($user, array $requiredRoles): bool
    {
        if (!method_exists($user, 'hasAnyPermission')) {
            return false;
        }

        $rolePermissionMap = RbacPermissionCatalog::rolePermissionMap();

        foreach ($requiredRoles as $requiredRole) {
            $permissions = $rolePermissionMap[$requiredRole] ?? null;
            if (!$permissions) {
                continue;
            }

            if ($user->hasAnyPermission($permissions)) {
                return true;
            }
        }

        return false;
    }
}