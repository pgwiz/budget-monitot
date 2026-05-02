<?php

namespace App\Services;

use App\Models\Allocation;
use App\Models\BudgetCycle;
use App\Models\Sector;

class BudgetCalculationService
{
    public function getTotalAllocated(?Sector $sector, BudgetCycle $cycle): string
    {
        $query = Allocation::where('budget_cycle_id', $cycle->id)
            ->whereIn('status', ['active', 'pending']);

        if ($sector === null) {
            $query->whereNull('from_sector_id');
        } else {
            $query->where('from_sector_id', $sector->id);
        }

        return (string) $query->sum('amount');
    }

    public function getTotalReceived(?Sector $sector, BudgetCycle $cycle): string
    {
        if ($sector === null) {
            return $cycle->total_budget;
        }

        return (string) Allocation::where('budget_cycle_id', $cycle->id)
            ->where('to_sector_id', $sector->id)
            ->whereIn('status', ['active', 'pending'])
            ->sum('amount');
    }

    public function getTotalRevoked(?Sector $sector, BudgetCycle $cycle): string
    {
        $query = Allocation::where('budget_cycle_id', $cycle->id)
            ->where('status', 'revoked');

        if ($sector === null) {
            $query->whereNull('from_sector_id');
        } else {
            $query->where('from_sector_id', $sector->id);
        }

        return (string) $query->sum('amount');
    }

    public function getNetAllocated(?Sector $sector, BudgetCycle $cycle): string
    {
        $allocated = $this->getTotalAllocated($sector, $cycle);
        return bcadd($allocated, '0', 2);
    }

    public function getAvailableBalance(?Sector $sector, BudgetCycle $cycle): string
    {
        $received = $this->getTotalReceived($sector, $cycle);
        $allocated = $this->getTotalAllocated($sector, $cycle);
        return bcsub($received, $allocated, 2);
    }

    public function getRemainingFromParent(Sector $sector, BudgetCycle $cycle): string
    {
        if ($sector->parent_id === null) {
            return $this->getAvailableBalance(null, $cycle);
        }

        return $this->getAvailableBalance($sector->parent, $cycle);
    }

    public function getUtilizationPercentage(?Sector $sector, BudgetCycle $cycle): string
    {
        $received = $this->getTotalReceived($sector, $cycle);
        if (bccomp($received, '0', 2) === 0) {
            return '0.00';
        }

        $allocated = $this->getTotalAllocated($sector, $cycle);
        return bcmul(bcdiv($allocated, $received, 4), '100', 2);
    }

    public function validateAllocationAmount(string $amount, ?Sector $fromSector, BudgetCycle $cycle): array
    {
        if (bccomp($amount, '0', 2) <= 0) {
            return ['valid' => false, 'message' => 'Amount must be greater than zero.'];
        }

        if (!$cycle->is_active) {
            return ['valid' => false, 'message' => 'Cannot allocate to an inactive budget cycle.'];
        }

        $available = $this->getAvailableBalance($fromSector, $cycle);
        if (bccomp($amount, $available, 2) > 0) {
            return [
                'valid' => false,
                'message' => 'Amount exceeds your available balance of KES ' . number_format((float) $available, 2),
            ];
        }

        return ['valid' => true, 'message' => ''];
    }

    public function getSectorTreeWithBalances(?Sector $rootSector, BudgetCycle $cycle): array
    {
        if ($rootSector === null) {
            $sectors = Sector::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
            $nodes = [];
            foreach ($sectors as $sector) {
                $nodes[] = $this->buildTreeNode($sector, $cycle);
            }
            return $nodes;
        }

        return [$this->buildTreeNode($rootSector, $cycle)];
    }

    private function buildTreeNode(Sector $sector, BudgetCycle $cycle, int $depth = 0): array
    {
        if ($depth > 10) {
            return [];
        }

        $allocated = $this->getTotalReceived($sector, $cycle);
        $distributed = $this->getTotalAllocated($sector, $cycle);
        $available = bcsub($allocated, $distributed, 2);
        $utilizedPct = bccomp($allocated, '0', 2) === 0
            ? '0.00'
            : bcmul(bcdiv($distributed, $allocated, 4), '100', 2);

        $children = [];
        foreach ($sector->children()->orderBy('sort_order')->get() as $child) {
            $children[] = $this->buildTreeNode($child, $cycle, $depth + 1);
        }

        return [
            'id' => $sector->id,
            'name' => $sector->name,
            'code' => $sector->code,
            'allocated' => $allocated,
            'available' => $available,
            'utilized_pct' => $utilizedPct,
            'children' => $children,
        ];
    }
}
