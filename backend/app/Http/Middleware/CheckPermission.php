<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$permissions
     */
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'Unauthorized. Please log in.',
            ], 401);
        }

        $user = $request->user();

        // Admin always has access
        if ($user->isAdmin()) {
            return $next($request);
        }

        if (method_exists($user, 'isOwner') && $user->isOwner()) {
            return $next($request);
        }

        // Check if user has any required permission without throwing when a permission key is missing in DB.
        $ownedPermissions = array_map(
            static fn ($name) => strtolower((string) $name),
            $user->getAllPermissions()->pluck('name')->toArray()
        );

        $requiredPermissions = array_map(
            static fn ($name) => strtolower((string) $name),
            $permissions
        );

        $hasPermission = count(array_intersect($ownedPermissions, $requiredPermissions)) > 0;

        if (!$hasPermission) {
            return response()->json([
                'message' => 'Access denied. Insufficient permissions.',
                'required_permissions' => $permissions,
                'your_permissions' => $ownedPermissions,
            ], 403);
        }

        return $next($request);
    }
}
