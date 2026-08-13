<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Support\Rbac\AdminPermission;
use App\Support\Rbac\AdminRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        DB::transaction(function (): void {
            $guard = 'admin';

            foreach (AdminPermission::all() as $permission) {
                Permission::findOrCreate($permission, $guard);
            }

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $roles = [
                AdminRole::SUPER_ADMIN => AdminPermission::all(),
                AdminRole::ADMIN => [
                    AdminPermission::ACCESS,
                    AdminPermission::USERS_VIEW,
                    AdminPermission::USERS_MANAGE,
                    AdminPermission::USERS_BAN,
                    AdminPermission::ROLES_VIEW,
                    AdminPermission::AUDIT_VIEW,
                    AdminPermission::CATEGORIES_MANAGE,
                    AdminPermission::REPORTS_VIEW,
                    AdminPermission::REPORTS_MODERATE,
                    AdminPermission::REPORTS_RESOLVE,
                    AdminPermission::FLAGS_MANAGE,
                    AdminPermission::SETTINGS_MANAGE,
                    AdminPermission::ANALYTICS_VIEW,
                    AdminPermission::GOVERNMENT_VIEW,
                    AdminPermission::GOVERNMENT_MANAGE,
                ],
                AdminRole::MODERATOR => [
                    AdminPermission::ACCESS,
                    AdminPermission::USERS_VIEW,
                    AdminPermission::REPORTS_VIEW,
                    AdminPermission::REPORTS_MODERATE,
                ],
                AdminRole::GOVERNMENT_ADMIN => [
                    AdminPermission::ACCESS,
                    AdminPermission::USERS_VIEW,
                    AdminPermission::REPORTS_VIEW,
                    AdminPermission::REPORTS_RESOLVE,
                    AdminPermission::ANALYTICS_VIEW,
                    AdminPermission::GOVERNMENT_VIEW,
                    AdminPermission::GOVERNMENT_MANAGE,
                ],
                AdminRole::DEPARTMENT_ADMIN => [
                    AdminPermission::ACCESS,
                    AdminPermission::REPORTS_VIEW,
                    AdminPermission::REPORTS_RESOLVE,
                ],
                AdminRole::OFFICER => [
                    AdminPermission::ACCESS,
                    AdminPermission::REPORTS_VIEW,
                    AdminPermission::REPORTS_RESOLVE,
                ],
                AdminRole::SUPPORT => [
                    AdminPermission::ACCESS,
                    AdminPermission::USERS_VIEW,
                ],
                AdminRole::ANALYTICS_VIEWER => [
                    AdminPermission::ACCESS,
                    AdminPermission::ANALYTICS_VIEW,
                ],
            ];

            foreach ($roles as $roleName => $permissions) {
                $role = Role::findOrCreate($roleName, $guard);
                $role->syncPermissions($permissions);
            }
        });
    }
}
