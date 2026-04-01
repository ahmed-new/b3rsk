<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'manage_users', 'view_users', 'manage_questionnaire', 'manage_payments',
            'review_requests', 'manage_mediators', 'manage_roles', 'view_audit_logs',
            'manage_admin_requests', 'manage_conflicts'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $roles = [
            'Super Admin' => $permissions,
            'Ops Admin' => ['manage_conflicts', 'manage_admin_requests'],
            'Reviewer' => ['review_requests'],
            'Finance' => ['manage_payments', 'view_audit_logs'],
            'Account Manager' => ['view_users', 'manage_mediators'],
            'Support' => ['view_users'],
            'Mediator Manager' => ['manage_mediators']
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }
    }
}
