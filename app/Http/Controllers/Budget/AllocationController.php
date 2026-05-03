<?php

namespace App\Http\Controllers\Budget;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAllocationRequest;
use App\Models\Allocation;
use App\Models\AuditLog;
use App\Models\BudgetCycle;
use App\Services\BudgetCalculationService;
use App\Services\HierarchyService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AllocationController extends Controller
{
    public function __construct(
        private BudgetCalculationService $budgetService,
        private HierarchyService $hierarchyService,
        private NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $cycle = BudgetCycle::where('is_active', true)->first();

        if (!$cycle) {
            return view('budget.allocate', [
                'cycle' => null,
                'sectors' => collect(),
                'availableBalance' => '0.00',
                'allocations' => collect(),
            ]);
        }

        $userSector = $user->responsibleSector;
        $allocatableSectors = $this->hierarchyService->getSectorsAllocatableTo($user);
        $availableBalance = $this->budgetService->getAvailableBalance($userSector, $cycle);

        $allocations = Allocation::where('budget_cycle_id', $cycle->id)
            ->where(function ($q) use ($userSector) {
                if ($userSector) {
                    $q->where('from_sector_id', $userSector->id);
                } else {
                    $q->whereNull('from_sector_id');
                }
            })
            ->whereIn('status', ['active', 'pending', 'revoked'])
            ->with(['toSector', 'revocation'])
            ->latest()
            ->get();

        $sectorBalances = [];
        foreach ($allocatableSectors as $sector) {
            $sectorBalances[$sector->id] = $this->budgetService->getTotalReceived($sector, $cycle);
        }

        return view('budget.allocate', [
            'cycle' => $cycle,
            'sectors' => $allocatableSectors,
            'availableBalance' => $availableBalance,
            'allocations' => $allocations,
            'sectorBalances' => $sectorBalances,
        ]);
    }

    public function store(StoreAllocationRequest $request)
    {
        $user = $request->user();
        $cycle = BudgetCycle::where('is_active', true)->firstOrFail();
        $userSector = $user->responsibleSector;

        $validation = $this->budgetService->validateAllocationAmount(
            (string) $request->input('amount'),
            $userSector,
            $cycle
        );

        if (!$validation['valid']) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $validation['message']], 422);
            }
            return back()->withErrors(['amount' => $validation['message']]);
        }

        $allocation = Allocation::create([
            'budget_cycle_id' => $cycle->id,
            'from_sector_id' => $userSector?->id,
            'to_sector_id' => $request->input('to_sector_id'),
            'allocated_by' => $user->id,
            'amount' => $request->input('amount'),
            'comment' => $request->input('comment'),
            'status' => 'active',
            'allocated_at' => now(),
        ]);

        $this->notificationService->notifyAllocation($allocation);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'allocated',
            'subject_type' => Allocation::class,
            'subject_id' => $allocation->id,
            'meta' => [
                'amount' => $allocation->amount,
                'to_sector' => $allocation->toSector->name,
                'from_sector' => $userSector?->name ?? 'Master Budget',
                'cycle_id' => $cycle->id,
            ],
            'ip_address' => $request->ip(),
        ]);

        $newBalance = $this->budgetService->getAvailableBalance($userSector, $cycle);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'allocation' => $allocation->load('toSector'),
                'new_balance' => $newBalance,
            ]);
        }

        return back()->with('success', 'Funds allocated successfully.');
    }
}
