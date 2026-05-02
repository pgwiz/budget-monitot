<?php

namespace App\Policies;

use App\Models\Allocation;
use App\Models\User;
use App\Services\HierarchyService;

class AllocationPolicy
{
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('allocate_funds');
    }

    public function revoke(User $user, Allocation $allocation): bool
    {
        if (!$user->hasPermissionTo('revoke_allocation')) {
            return false;
        }

        if ($allocation->allocated_by === $user->id) {
            return true;
        }

        $hierarchyService = app(HierarchyService::class);
        $visibleSectors = $hierarchyService->getSectorsVisibleTo($user);

        if ($allocation->from_sector_id === null) {
            return $user->hasRole(['super_admin', 'ceo']);
        }

        return $visibleSectors->contains('id', $allocation->from_sector_id);
    }
}
