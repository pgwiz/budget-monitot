<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Services\BudgetCalculationService;
use App\Services\HierarchyService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private BudgetCalculationService $budgetService,
        private HierarchyService $hierarchyService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $cycle = BudgetCycle::where('is_active', true)->first();

        if (!$cycle) {
            return view('dashboard.index', [
                'cycle' => null,
                'isCeo' => false,
                'stats' => [],
                'sectors' => collect(),
                'recentActivity' => collect(),
            ]);
        }

        if ($user->hasRole(['super_admin', 'ceo'])) {
            return $this->ceoView($user, $cycle);
        }

        return $this->officerView($user, $cycle);
    }

    private function ceoView($user, BudgetCycle $cycle)
    {
        $totalBudget = $cycle->total_budget;
        $totalAllocated = $this->budgetService->getTotalAllocated(null, $cycle);
        $totalRevoked = $this->budgetService->getTotalRevoked(null, $cycle);
        $available = $this->budgetService->getAvailableBalance(null, $cycle);
        $utilization = $this->budgetService->getUtilizationPercentage(null, $cycle);

        $topSectors = Sector::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($sector) use ($cycle) {
                return [
                    'sector' => $sector,
                    'allocated' => $this->budgetService->getTotalReceived($sector, $cycle),
                    'utilization' => $this->budgetService->getUtilizationPercentage($sector, $cycle),
                ];
            });

        $recentActivity = AuditLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', [
            'cycle' => $cycle,
            'isCeo' => true,
            'stats' => [
                'total_budget' => $totalBudget,
                'total_allocated' => $totalAllocated,
                'total_revoked' => $totalRevoked,
                'available' => $available,
                'utilization' => $utilization,
            ],
            'sectors' => $topSectors,
            'recentActivity' => $recentActivity,
        ]);
    }

    private function officerView($user, BudgetCycle $cycle)
    {
        $sector = $user->responsibleSector;

        if (!$sector) {
            return view('dashboard.index', [
                'cycle' => $cycle,
                'isCeo' => false,
                'stats' => [],
                'sectors' => collect(),
                'recentActivity' => collect(),
                'mySector' => null,
            ]);
        }

        $myAllocated = $this->budgetService->getTotalReceived($sector, $cycle);
        $distributed = $this->budgetService->getTotalAllocated($sector, $cycle);
        $remaining = $this->budgetService->getAvailableBalance($sector, $cycle);

        $subSectors = $sector->children()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($child) use ($cycle) {
                return [
                    'sector' => $child,
                    'allocated' => $this->budgetService->getTotalReceived($child, $cycle),
                    'utilization' => $this->budgetService->getUtilizationPercentage($child, $cycle),
                ];
            });

        $sectorIds = $this->hierarchyService->getDescendants($sector)->pluck('id')->push($sector->id);
        $recentActivity = AuditLog::with('user')
            ->where(function ($q) use ($sectorIds) {
                $q->whereIn('subject_id', $sectorIds)
                    ->whereIn('subject_type', ['App\Models\Sector', 'App\Models\Allocation']);
            })
            ->orWhere('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', [
            'cycle' => $cycle,
            'isCeo' => false,
            'stats' => [
                'my_allocated' => $myAllocated,
                'distributed' => $distributed,
                'remaining' => $remaining,
            ],
            'sectors' => $subSectors,
            'recentActivity' => $recentActivity,
            'mySector' => $sector,
        ]);
    }
}
