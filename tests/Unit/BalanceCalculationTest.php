<?php

namespace Tests\Unit;

use App\Models\Allocation;
use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Models\User;
use App\Services\BudgetCalculationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalanceCalculationTest extends TestCase
{
    use RefreshDatabase;

    private BudgetCalculationService $service;
    private BudgetCycle $cycle;
    private User $ceo;
    private Sector $ministry;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new BudgetCalculationService();

        $this->ceo = User::factory()->create();

        $this->cycle = BudgetCycle::create([
            'name' => 'FY Test',
            'total_budget' => 500000000.00,
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'is_active' => true,
            'created_by' => $this->ceo->id,
        ]);

        $this->ministry = Sector::create([
            'name' => 'MOA',
            'code' => 'MOA',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    public function test_initial_ceo_balance_equals_total_budget(): void
    {
        $balance = $this->service->getAvailableBalance(null, $this->cycle);
        $this->assertEquals(0, bccomp($balance, '500000000.00', 2));
    }

    public function test_balance_decreases_after_allocation(): void
    {
        Allocation::create([
            'budget_cycle_id' => $this->cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => $this->ministry->id,
            'allocated_by' => $this->ceo->id,
            'amount' => 100000000.00,
            'status' => 'active',
            'allocated_at' => now(),
        ]);

        $balance = $this->service->getAvailableBalance(null, $this->cycle);
        $this->assertEquals(0, bccomp($balance, '400000000.00', 2));
    }

    public function test_revoked_allocations_do_not_reduce_balance(): void
    {
        Allocation::create([
            'budget_cycle_id' => $this->cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => $this->ministry->id,
            'allocated_by' => $this->ceo->id,
            'amount' => 100000000.00,
            'status' => 'revoked',
            'allocated_at' => now(),
        ]);

        $balance = $this->service->getAvailableBalance(null, $this->cycle);
        $this->assertEquals(0, bccomp($balance, '500000000.00', 2));
    }

    public function test_utilization_percentage_calculation(): void
    {
        Allocation::create([
            'budget_cycle_id' => $this->cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => $this->ministry->id,
            'allocated_by' => $this->ceo->id,
            'amount' => 250000000.00,
            'status' => 'active',
            'allocated_at' => now(),
        ]);

        $utilization = $this->service->getUtilizationPercentage(null, $this->cycle);
        $this->assertEquals(0, bccomp($utilization, '50.00', 2));
    }

    public function test_bcmath_precision_with_decimals(): void
    {
        Allocation::create([
            'budget_cycle_id' => $this->cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => $this->ministry->id,
            'allocated_by' => $this->ceo->id,
            'amount' => 33333333.33,
            'status' => 'active',
            'allocated_at' => now(),
        ]);

        $balance = $this->service->getAvailableBalance(null, $this->cycle);
        $this->assertEquals(0, bccomp($balance, '466666666.67', 2));
    }

    public function test_sector_received_sum(): void
    {
        Allocation::create([
            'budget_cycle_id' => $this->cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => $this->ministry->id,
            'allocated_by' => $this->ceo->id,
            'amount' => 100000000.00,
            'status' => 'active',
            'allocated_at' => now(),
        ]);

        Allocation::create([
            'budget_cycle_id' => $this->cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => $this->ministry->id,
            'allocated_by' => $this->ceo->id,
            'amount' => 50000000.00,
            'status' => 'active',
            'allocated_at' => now(),
        ]);

        $received = $this->service->getTotalReceived($this->ministry, $this->cycle);
        $this->assertEquals(0, bccomp($received, '150000000.00', 2));
    }

    public function test_validate_amount_exceeding_available(): void
    {
        $result = $this->service->validateAllocationAmount('600000000.00', null, $this->cycle);
        $this->assertFalse($result['valid']);
    }

    public function test_validate_zero_amount(): void
    {
        $result = $this->service->validateAllocationAmount('0', null, $this->cycle);
        $this->assertFalse($result['valid']);
    }
}
