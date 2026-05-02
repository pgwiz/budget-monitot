<?php

namespace Tests\Feature;

use App\Models\Allocation;
use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TrackApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (['allocate_funds', 'revoke_allocation', 'view_all_sectors', 'view_own_sector', 'view_child_sectors'] as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        $ceoRole = Role::firstOrCreate(['name' => 'ceo']);
        $ceoRole->givePermissionTo(['allocate_funds', 'revoke_allocation', 'view_all_sectors', 'view_own_sector', 'view_child_sectors']);
    }

    public function test_track_json_returns_correct_structure(): void
    {
        $ceo = User::factory()->create();
        $ceo->assignRole('ceo');

        $cycle = BudgetCycle::create([
            'name' => 'Test', 'total_budget' => 500000000, 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'is_active' => true, 'created_by' => $ceo->id,
        ]);

        $ministry = Sector::create(['name' => 'MOA', 'code' => 'MOA', 'is_active' => true, 'sort_order' => 1]);
        $dept = Sector::create(['name' => 'Crop Prod', 'code' => 'MOA-CP', 'parent_id' => $ministry->id, 'is_active' => true, 'sort_order' => 1]);

        Allocation::create([
            'budget_cycle_id' => $cycle->id, 'from_sector_id' => null, 'to_sector_id' => $ministry->id,
            'allocated_by' => $ceo->id, 'amount' => 100000000, 'status' => 'active', 'allocated_at' => now(),
        ]);

        $response = $this->actingAs($ceo)->getJson(route('budget.track.json', $ministry));

        $response->assertOk()
            ->assertJsonStructure([[
                'id', 'name', 'code', 'allocated', 'available', 'utilized_pct', 'children',
            ]]);
    }

    public function test_track_json_shows_children(): void
    {
        $ceo = User::factory()->create();
        $ceo->assignRole('ceo');

        $cycle = BudgetCycle::create([
            'name' => 'Test', 'total_budget' => 500000000, 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'is_active' => true, 'created_by' => $ceo->id,
        ]);

        $ministry = Sector::create(['name' => 'MOA', 'code' => 'MOA', 'is_active' => true, 'sort_order' => 1]);
        $dept1 = Sector::create(['name' => 'Dept 1', 'code' => 'D1', 'parent_id' => $ministry->id, 'is_active' => true, 'sort_order' => 1]);
        $dept2 = Sector::create(['name' => 'Dept 2', 'code' => 'D2', 'parent_id' => $ministry->id, 'is_active' => true, 'sort_order' => 2]);

        $response = $this->actingAs($ceo)->getJson(route('budget.track.json', $ministry));

        $response->assertOk();
        $data = $response->json();
        $this->assertNotEmpty($data);
        $this->assertCount(2, $data[0]['children']);
    }

    public function test_track_json_accuracy(): void
    {
        $ceo = User::factory()->create();
        $ceo->assignRole('ceo');

        $cycle = BudgetCycle::create([
            'name' => 'Test', 'total_budget' => 500000000, 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'is_active' => true, 'created_by' => $ceo->id,
        ]);

        $ministry = Sector::create(['name' => 'MOA', 'code' => 'MOA', 'is_active' => true, 'sort_order' => 1]);

        Allocation::create([
            'budget_cycle_id' => $cycle->id, 'from_sector_id' => null, 'to_sector_id' => $ministry->id,
            'allocated_by' => $ceo->id, 'amount' => 100000000, 'status' => 'active', 'allocated_at' => now(),
        ]);

        $response = $this->actingAs($ceo)->getJson(route('budget.track.json', $ministry));

        $data = $response->json();
        $this->assertEquals(0, bccomp($data[0]['allocated'], '100000000.00', 2));
    }
}
