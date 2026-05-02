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

class RevocationTest extends TestCase
{
    use RefreshDatabase;

    private User $ceo;
    private BudgetCycle $cycle;
    private Sector $ministry;
    private Allocation $allocation;

    protected function setUp(): void
    {
        parent::setUp();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::firstOrCreate(['name' => 'allocate_funds']);
        Permission::firstOrCreate(['name' => 'revoke_allocation']);
        Permission::firstOrCreate(['name' => 'view_all_sectors']);
        Permission::firstOrCreate(['name' => 'view_own_sector']);
        Permission::firstOrCreate(['name' => 'view_child_sectors']);

        $role = Role::firstOrCreate(['name' => 'ceo']);
        $role->givePermissionTo(['allocate_funds', 'revoke_allocation', 'view_all_sectors', 'view_own_sector', 'view_child_sectors']);

        $viewerRole = Role::firstOrCreate(['name' => 'viewer']);
        Permission::firstOrCreate(['name' => 'view_child_sectors']);
        $viewerRole->givePermissionTo(['view_own_sector', 'view_child_sectors']);

        $this->ceo = User::factory()->create();
        $this->ceo->assignRole('ceo');

        $this->cycle = BudgetCycle::create([
            'name' => 'FY 2024/2025',
            'total_budget' => 500000000.00,
            'start_date' => '2024-07-01',
            'end_date' => '2025-06-30',
            'is_active' => true,
            'created_by' => $this->ceo->id,
        ]);

        $this->ministry = Sector::create([
            'name' => 'Ministry of Agriculture',
            'code' => 'MOA',
            'parent_id' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->allocation = Allocation::create([
            'budget_cycle_id' => $this->cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => $this->ministry->id,
            'allocated_by' => $this->ceo->id,
            'amount' => 100000000,
            'status' => 'active',
            'allocated_at' => now(),
        ]);
    }

    public function test_ceo_can_revoke_own_allocation(): void
    {
        $response = $this->actingAs($this->ceo)
            ->postJson(route('budget.revoke', $this->allocation), [
                'reason' => 'Budget reallocation needed for emergency.',
            ]);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('allocations', [
            'id' => $this->allocation->id,
            'status' => 'revoked',
        ]);
    }

    public function test_viewer_cannot_revoke_allocation(): void
    {
        $viewer = User::factory()->create();
        $viewer->assignRole('viewer');

        $response = $this->actingAs($viewer)
            ->postJson(route('budget.revoke', $this->allocation), [
                'reason' => 'I want to revoke this allocation from here.',
            ]);

        $response->assertStatus(403);
    }

    public function test_cannot_revoke_already_revoked_allocation(): void
    {
        $this->allocation->update(['status' => 'revoked']);

        $response = $this->actingAs($this->ceo)
            ->postJson(route('budget.revoke', $this->allocation), [
                'reason' => 'Trying to revoke again for no reason.',
            ]);

        $response->assertStatus(422);
    }

    public function test_revocation_requires_reason(): void
    {
        $response = $this->actingAs($this->ceo)
            ->postJson(route('budget.revoke', $this->allocation), [
                'reason' => '',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['reason']);
    }

    public function test_revocation_creates_audit_log(): void
    {
        $this->actingAs($this->ceo)
            ->postJson(route('budget.revoke', $this->allocation), [
                'reason' => 'Emergency reallocation to health sector.',
            ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->ceo->id,
            'action' => 'revoked',
        ]);
    }
}
