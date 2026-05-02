<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BudgetCycle;
use App\Models\Sector;
use App\Services\HierarchyService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private HierarchyService $hierarchyService
    ) {}

    public function index(Request $request)
    {
        $cycles = BudgetCycle::orderByDesc('created_at')->get();
        $sectors = Sector::orderBy('depth')->orderBy('sort_order')->get();

        $query = AuditLog::with(['user', 'subject']);

        if ($request->filled('cycle_id')) {
            $query->where('meta->cycle_id', $request->input('cycle_id'));
        }

        if ($request->filled('sector_id')) {
            $sector = Sector::find($request->input('sector_id'));
            if ($sector) {
                $sectorIds = $this->hierarchyService->getDescendants($sector)->pluck('id')->push($sector->id);
                $query->where(function ($q) use ($sectorIds) {
                    $q->whereIn('subject_id', $sectorIds)
                        ->where('subject_type', Sector::class);
                });
            }
        }

        if ($request->filled('action_type')) {
            $query->where('action', $request->input('action_type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $logs = $query->latest()->paginate(25)->appends($request->query());

        return view('admin.reports', compact('logs', 'cycles', 'sectors'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = AuditLog::with(['user', 'subject']);

        if ($request->filled('cycle_id')) {
            $query->where('meta->cycle_id', $request->input('cycle_id'));
        }

        if ($request->filled('action_type')) {
            $query->where('action', $request->input('action_type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $logs = $query->latest()->get();

        return new StreamedResponse(function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Actor', 'Action', 'Subject', 'Details']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->user?->name ?? 'System',
                    $log->action,
                    $log->subject_type ? class_basename($log->subject_type) . ' #' . $log->subject_id : '-',
                    json_encode($log->meta),
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="audit_report_' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}
