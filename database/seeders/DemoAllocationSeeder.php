<?php

namespace Database\Seeders;

use App\Models\Allocation;
use App\Models\AllocationRevocation;
use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAllocationSeeder extends Seeder
{
    public function run(): void
    {
        $cycle = BudgetCycle::where('is_active', true)->firstOrFail();
        $ceo = User::where('email', 'ceo@budget.go.ke')->first();

        $ministryAllocations = [
            'MOA' => 120000000,
            'MOH' => 100000000,
            'MOE' => 90000000,
            'MOF' => 45000000,
            'MOI' => 50000000,
        ];

        foreach ($ministryAllocations as $code => $amount) {
            $sector = Sector::where('code', $code)->first();
            if (!$sector) continue;

            Allocation::create([
                'budget_cycle_id' => $cycle->id,
                'from_sector_id' => null,
                'to_sector_id' => $sector->id,
                'allocated_by' => $ceo->id,
                'amount' => $amount,
                'comment' => "FY 2024/2025 allocation to {$sector->name}",
                'status' => 'active',
                'allocated_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        $deptAllocations = [
            'MOA' => ['MOA-CP' => 50000000, 'MOA-LD' => 40000000, 'MOA-AR' => 25000000],
            'MOH' => ['MOH-PH' => 45000000, 'MOH-MS' => 35000000, 'MOH-PS' => 18000000],
            'MOE' => ['MOE-BE' => 40000000, 'MOE-HE' => 30000000, 'MOE-TD' => 15000000],
        ];

        foreach ($deptAllocations as $ministryCode => $depts) {
            $ministry = Sector::where('code', $ministryCode)->first();
            if (!$ministry) continue;

            $officer = $ministry->responsibleUser;
            if (!$officer) continue;

            foreach ($depts as $deptCode => $amount) {
                $dept = Sector::where('code', $deptCode)->first();
                if (!$dept) continue;

                Allocation::create([
                    'budget_cycle_id' => $cycle->id,
                    'from_sector_id' => $ministry->id,
                    'to_sector_id' => $dept->id,
                    'allocated_by' => $officer->id,
                    'amount' => $amount,
                    'comment' => "Department allocation to {$dept->name}",
                    'status' => 'active',
                    'allocated_at' => now()->subDays(rand(1, 20)),
                ]);
            }
        }

        $revokedAllocation = Allocation::create([
            'budget_cycle_id' => $cycle->id,
            'from_sector_id' => null,
            'to_sector_id' => Sector::where('code', 'MOF')->first()->id,
            'allocated_by' => $ceo->id,
            'amount' => 5000000,
            'comment' => 'Additional allocation (later revoked)',
            'status' => 'revoked',
            'allocated_at' => now()->subDays(10),
        ]);

        AllocationRevocation::create([
            'allocation_id' => $revokedAllocation->id,
            'revoked_by' => $ceo->id,
            'reason' => 'Budget reallocation required due to emergency spending on health sector.',
            'revoked_at' => now()->subDays(5),
        ]);
    }
}
