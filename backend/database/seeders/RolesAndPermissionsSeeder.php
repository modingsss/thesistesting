<?php

namespace Database\Seeders;

use App\Support\RbacPermissionCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $canonicalPermissionNames = RbacPermissionCatalog::allPermissionNames();
        $guardName = RbacPermissionCatalog::guardName();
        $standardRoleNames = ['admin', 'owner', 'hr_manager', 'hr', 'hr_staff', 'manager', 'frontdesk', 'finance', 'employee', 'member'];

        foreach ($canonicalPermissionNames as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => $guardName,
            ]);
        }

        $obsoletePermissionIds = Permission::query()
            ->where(function ($query) use ($canonicalPermissionNames, $guardName) {
                $query->whereNotIn('name', $canonicalPermissionNames)
                    ->orWhere('guard_name', '!=', $guardName);
            })
            ->pluck('id')
            ->all();

        foreach ($obsoletePermissionIds as $permissionId) {
            DB::table('role_has_permissions')->where('permission_id', $permissionId)->delete();
            DB::table('model_has_permissions')->where('permission_id', $permissionId)->delete();
            Permission::query()->whereKey($permissionId)->delete();
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $obsoleteRoleIds = Role::query()
            ->whereIn('name', $standardRoleNames)
            ->where('guard_name', '!=', $guardName)
            ->pluck('id')
            ->all();

        foreach ($obsoleteRoleIds as $roleId) {
            DB::table('role_has_permissions')->where('role_id', $roleId)->delete();
            DB::table('model_has_roles')->where('role_id', $roleId)->delete();
            Role::query()->whereKey($roleId)->delete();
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => $guardName]);
        $adminRole->syncPermissions($canonicalPermissionNames);

        $ownerRole = Role::firstOrCreate(['name' => 'owner', 'guard_name' => $guardName]);
        $ownerRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('owner'));

        $hrManagerRole = Role::firstOrCreate(['name' => 'hr_manager', 'guard_name' => $guardName]);
        $hrManagerRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('hr_manager'));

        $hrRole = Role::firstOrCreate(['name' => 'hr', 'guard_name' => $guardName]);
        $hrRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('hr'));

        $hrStaffRole = Role::firstOrCreate(['name' => 'hr_staff', 'guard_name' => $guardName]);
        $hrStaffRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('hr_staff'));

        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => $guardName]);
        $managerRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('manager'));

        $frontdeskRole = Role::firstOrCreate(['name' => 'frontdesk', 'guard_name' => $guardName]);
        $frontdeskRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('frontdesk'));

        $financeRole = Role::firstOrCreate(['name' => 'finance', 'guard_name' => $guardName]);
        $financeRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('finance'));

        $employeeRole = Role::firstOrCreate(['name' => 'employee', 'guard_name' => $guardName]);
        $employeeRole->syncPermissions(RbacPermissionCatalog::permissionsForRole('employee'));

        $memberRole = Role::firstOrCreate(['name' => 'member', 'guard_name' => $guardName]);
        $memberRole->syncPermissions([]);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
