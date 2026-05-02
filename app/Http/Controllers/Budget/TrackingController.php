<?php

namespace App\Http\Controllers\Budget;

use App\Http\Controllers\Controller;
use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Services\BudgetCalculationService;
use App\Services\HierarchyService;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function __construct(
        private BudgetCalculationService $budgetService,
        private HierarchyService $hierarchyService
    ) {}

    public function show(Request $request, Sector $sector)
    {
        $this->authorize('view', $sector);

        $ancestors = $this->hierarchyService->getAncestors($sector);

        return view('budget.track', [
            'sector' => $sector,
            'ancestors' => $ancestors,
        ]);
    }

    public function treeJson(Request $request, Sector $sector)
    {
        $this->authorize('view', $sector);

        $cycle = BudgetCycle::where('is_active', true)->first();

        if (!$cycle) {
            return response()->json([]);
        }

        $tree = $this->budgetService->getSectorTreeWithBalances($sector, $cycle);

        return response()->json($tree);
    }
}
