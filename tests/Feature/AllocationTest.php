<?php

namespace Tests\Feature;

use App\Models\Allocation;
use App\Models\AuditLog;
use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AllocationTest extends TestCase
{
    use RefreshDatabase;

    private User $ceo;
    private BudgetCycle $cycle;
    private Sector $ministry;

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
    }

    public function test_ceo_can_store_allocation(): void
    {
        $response = $this->actingAs($this->ceo)
            ->postJson(route('budget.allocate.store'), [
                'to_sector_id' => $this->ministry->id,
                'amount' => 100000000,
                'comment' => 'Test allocation',
            ]);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('allocations', [
            'to_sector_id' => $this->ministry->id,
            'amount' => 100000000,
            'status' => 'active',
        ]);
    }

    public function test_allocation_creates_audit_log(): void
    {
        $this->actingAs($this->ceo)
            ->postJson(route('budget.allocate.store'), [
                'to_sector_id' => $this->ministry->id,
                'amount' => 50000000,
            ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->ceo->id,
            'action' => 'allocated',
        ]);
    }

    public function test_allocation_validates_required_fields(): void
    {
        $response = $this->actingAs($this->ceo)
            ->postJson(route('budget.allocate.store'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['to_sector_id', 'amount']);
    }

    public function test_allocation_sends_notification_to_sector_officer(): void
    {
        $officer = User::factory()->create();
        $this->ministry->update(['responsible_user_id' => $officer->id]);

        $this->actingAs($this->ceo)
            ->postJson(route('budget.allocate.store'), [
                'to_sector_id' => $this->ministry->id,
                'amount' => 50000000,
                'comment' => 'Q1 allocation',
            ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $officer->id,
            'notifiable_type' => User::class,
        ]);
    }

    public function test_allocation_over_available_balance_fails(): void
    {
        $response = $this->actingAs($this->ceo)
            ->postJson(route('budget.allocate.store'), [
                'to_sector_id' => $this->ministry->id,
                'amount' => 600000000,
            ]);

        $response->assertStatus(422);
    }

    public function test_allocation_returns_updated_balance(): void
    {
        $response = $this->actingAs($this->ceo)
            ->postJson(route('budget.allocate.store'), [
                'to_sector_id' => $this->ministry->id,
                'amount' => 100000000,
            ]);

        $response->assertOk()
            ->assertJsonStructure(['success', 'allocation', 'new_balance']);
    }
}
