<?php

namespace App\Policies;

use App\Models\Sector;
use App\Models\User;
use App\Services\HierarchyService;

class SectorPolicy
{
    public function view(User $user, Sector $sector): bool
    {
        $hierarchyService = app(HierarchyService::class);
        $visibleSectors = $hierarchyService->getSectorsVisibleTo($user);

        return $visibleSectors->contains('id', $sector->id);
    }

    public function manage(User $user): bool
    {
        return $user->hasPermissionTo('manage_sectors');
    }
}
