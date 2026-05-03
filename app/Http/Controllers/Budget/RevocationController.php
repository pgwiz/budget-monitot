<?php

namespace App\Http\Controllers\Budget;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRevocationRequest;
use App\Models\Allocation;
use App\Models\AllocationRevocation;
use App\Models\AuditLog;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class RevocationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    public function store(StoreRevocationRequest $request, Allocation $allocation)
    {
        $user = $request->user();

        $this->authorize('revoke', $allocation);

        if ($allocation->status === 'revoked') {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'This allocation has already been revoked.'], 422);
            }
            return back()->withErrors(['reason' => 'This allocation has already been revoked.']);
        }

        $revocation = AllocationRevocation::create([
            'allocation_id' => $allocation->id,
            'revoked_by' => $user->id,
            'reason' => $request->input('reason'),
            'revoked_at' => now(),
        ]);

        $allocation->update(['status' => 'revoked']);

        $this->notificationService->notifyRevocation($revocation);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'revoked',
            'subject_type' => Allocation::class,
            'subject_id' => $allocation->id,
            'meta' => [
                'amount' => $allocation->amount,
                'to_sector' => $allocation->toSector->name,
                'reason' => $revocation->reason,
            ],
            'ip_address' => $request->ip(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Allocation revoked successfully.']);
        }

        return back()->with('success', 'Allocation revoked successfully.');
    }
}
