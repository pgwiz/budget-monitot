<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BudgetCycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BudgetCycleController extends Controller
{
    public function index()
    {
        $cycles = BudgetCycle::orderByDesc('is_active')->orderByDesc('created_at')->get();

        return view('admin.cycles', compact('cycles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'total_budget' => ['required', 'numeric', 'min:1'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $validated['created_by'] = $request->user()->id;
        $validated['is_active'] = false;

        $cycle = BudgetCycle::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'cycle' => $cycle]);
        }

        return back()->with('success', 'Budget cycle created successfully.');
    }

    public function activate(Request $request, BudgetCycle $cycle)
    {
        DB::transaction(function () use ($cycle) {
            BudgetCycle::where('is_active', true)->update(['is_active' => false]);
            $cycle->update(['is_active' => true]);
        });

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'cycle_activated',
            'subject_type' => BudgetCycle::class,
            'subject_id' => $cycle->id,
            'meta' => ['name' => $cycle->name],
            'ip_address' => $request->ip(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Budget cycle activated.');
    }

    public function update(Request $request, BudgetCycle $cycle)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'total_budget' => ['sometimes', 'numeric', 'min:1'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date'],
        ]);

        $cycle->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'cycle' => $cycle]);
        }

        return back()->with('success', 'Budget cycle updated.');
    }
}
