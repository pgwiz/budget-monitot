<?php

namespace Tests\Feature;

use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class HierarchyAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (['allocate_funds', 'revoke_allocation', 'view_all_sectors', 'view_own_sector', 'view_child_sectors', 'manage_sectors', 'manage_users'] as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        $ceoRole = Role::firstOrCreate(['name' => 'ceo']);
        $ceoRole->givePermissionTo(['allocate_funds', 'revoke_allocation', 'view_all_sectors', 'view_own_sector', 'view_child_sectors']);

        $mhRole = Role::firstOrCreate(['name' => 'ministry_head']);
        $mhRole->givePermissionTo(['allocate_funds', 'revoke_allocation', 'view_own_sector', 'view_child_sectors']);
    }

    public function test_ministry_head_can_view_own_sector(): void
    {
        $admin = User::factory()->create();
        $cycle = BudgetCycle::create([
            'name' => 'Test', 'total_budget' => 1000000, 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'is_active' => true, 'created_by' => $admin->id,
        ]);

        $ministry = Sector::create(['name' => 'MOA', 'code' => 'MOA', 'is_active' => true, 'sort_order' => 1]);

        $user = User::factory()->create();
        $user->assignRole('ministry_head');
        $ministry->update(['responsible_user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('budget.track', $ministry));
        $response->assertStatus(200);
    }

    public function test_ministry_head_cannot_view_other_ministry(): void
    {
        $admin = User::factory()->create();
        $cycle = BudgetCycle::create([
            'name' => 'Test', 'total_budget' => 1000000, 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'is_active' => true, 'created_by' => $admin->id,
        ]);

        $moa = Sector::create(['name' => 'MOA', 'code' => 'MOA', 'is_active' => true, 'sort_order' => 1]);
        $moh = Sector::create(['name' => 'MOH', 'code' => 'MOH', 'is_active' => true, 'sort_order' => 2]);

        $moaHead = User::factory()->create();
        $moaHead->assignRole('ministry_head');
        $moa->update(['responsible_user_id' => $moaHead->id]);

        $response = $this->actingAs($moaHead)->get(route('budget.track', $moh));
        $response->assertStatus(403);
    }

    public function test_ceo_can_view_any_sector(): void
    {
        $ceo = User::factory()->create();
        $ceo->assignRole('ceo');

        $cycle = BudgetCycle::create([
            'name' => 'Test', 'total_budget' => 1000000, 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'is_active' => true, 'created_by' => $ceo->id,
        ]);

        $sector = Sector::create(['name' => 'Any Sector', 'code' => 'AS1', 'is_active' => true, 'sort_order' => 1]);

        $response = $this->actingAs($ceo)->get(route('budget.track', $sector));
        $response->assertStatus(200);
    }
}
