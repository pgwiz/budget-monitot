<?php

namespace App\Observers;

use App\Models\Sector;

class SectorObserver
{
    public function creating(Sector $sector): void
    {
        $this->computeDepth($sector);
    }

    public function updating(Sector $sector): void
    {
        if ($sector->isDirty('parent_id')) {
            $this->computeDepth($sector);
        }
    }

    public function updated(Sector $sector): void
    {
        if ($sector->wasChanged('parent_id') || $sector->wasChanged('depth')) {
            $this->updateDescendantDepths($sector);
        }
    }

    private function computeDepth(Sector $sector): void
    {
        if ($sector->parent_id === null) {
            $sector->depth = 0;
        } else {
            $parent = Sector::find($sector->parent_id);
            $sector->depth = $parent ? $parent->depth + 1 : 0;
        }
    }

    private function updateDescendantDepths(Sector $sector): void
    {
        foreach ($sector->children as $child) {
            $child->depth = $sector->depth + 1;
            $child->saveQuietly();
            $this->updateDescendantDepths($child);
        }
    }
}
