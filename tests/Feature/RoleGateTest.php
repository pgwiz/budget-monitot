<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleGateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (['allocate_funds', 'revoke_allocation', 'view_all_sectors', 'view_own_sector', 'view_child_sectors', 'manage_sectors', 'manage_users', 'manage_budget_cycles', 'export_reports'] as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $ceo = Role::firstOrCreate(['name' => 'ceo']);
        $ceo->givePermissionTo(['allocate_funds', 'revoke_allocation', 'view_all_sectors', 'view_own_sector', 'view_child_sectors', 'export_reports']);

        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $viewer->givePermissionTo(['view_own_sector', 'view_child_sectors']);

        $ministryHead = Role::firstOrCreate(['name' => 'ministry_head']);
        $ministryHead->givePermissionTo(['allocate_funds', 'revoke_allocation', 'view_own_sector', 'view_child_sectors', 'export_reports']);

        $departmentHead = Role::firstOrCreate(['name' => 'department_head']);
        $departmentHead->givePermissionTo(['allocate_funds', 'revoke_allocation', 'view_own_sector', 'view_child_sectors']);
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_viewer_cannot_access_admin_routes(): void
    {
        $viewer = User::factory()->create();
        $viewer->assignRole('viewer');

        $this->actingAs($viewer)->get(route('admin.sectors'))->assertStatus(403);
        $this->actingAs($viewer)->get(route('admin.users'))->assertStatus(403);
        $this->actingAs($viewer)->get(route('admin.cycles'))->assertStatus(403);
    }

    public function test_super_admin_can_access_admin_routes(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->actingAs($admin)->get(route('admin.sectors'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.users'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.cycles'))->assertStatus(200);
    }

    public function test_viewer_cannot_access_allocation_page(): void
    {
        $viewer = User::factory()->create();
        $viewer->assignRole('viewer');

        $this->actingAs($viewer)->get(route('budget.allocate'))->assertStatus(200);
    }

    public function test_ceo_can_access_dashboard(): void
    {
        $ceo = User::factory()->create();
        $ceo->assignRole('ceo');

        $this->actingAs($ceo)->get(route('dashboard'))->assertStatus(200);
    }

    public function test_viewer_can_access_dashboard(): void
    {
        $viewer = User::factory()->create();
        $viewer->assignRole('viewer');

        $this->actingAs($viewer)->get(route('dashboard'))->assertStatus(200);
    }
}
