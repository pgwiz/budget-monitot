<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage_budget_cycles',
            'allocate_funds',
            'revoke_allocation',
            'view_own_sector',
            'view_child_sectors',
            'view_all_sectors',
            'manage_sectors',
            'manage_users',
            'export_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $ceo = Role::firstOrCreate(['name' => 'ceo']);
        $ceo->givePermissionTo([
            'allocate_funds',
            'revoke_allocation',
            'view_own_sector',
            'view_child_sectors',
            'view_all_sectors',
            'export_reports',
        ]);

        $ministryHead = Role::firstOrCreate(['name' => 'ministry_head']);
        $ministryHead->givePermissionTo([
            'allocate_funds',
            'revoke_allocation',
            'view_own_sector',
            'view_child_sectors',
            'export_reports',
        ]);

        $departmentHead = Role::firstOrCreate(['name' => 'department_head']);
        $departmentHead->givePermissionTo([
            'allocate_funds',
            'revoke_allocation',
            'view_own_sector',
            'view_child_sectors',
        ]);

        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $viewer->givePermissionTo([
            'view_own_sector',
            'view_child_sectors',
        ]);
    }
}
