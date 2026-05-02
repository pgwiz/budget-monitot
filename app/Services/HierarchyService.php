<?php

namespace App\Services;

use App\Models\Sector;
use App\Models\User;
use Illuminate\Support\Collection;

class HierarchyService
{
    public function getAncestors(Sector $sector): Collection
    {
        $ancestors = collect();
        $current = $sector->parent;
        $guard = 0;

        while ($current !== null && $guard < 20) {
            $ancestors->prepend($current);
            $current = $current->parent;
            $guard++;
        }

        return $ancestors;
    }

    public function getDescendants(Sector $sector, int $maxDepth = 10): Collection
    {
        $descendants = collect();
        $this->collectDescendants($sector, $descendants, 0, $maxDepth);
        return $descendants;
    }

    private function collectDescendants(Sector $sector, Collection &$descendants, int $depth, int $maxDepth): void
    {
        if ($depth >= $maxDepth) {
            return;
        }

        foreach ($sector->children as $child) {
            $descendants->push($child);
            $this->collectDescendants($child, $descendants, $depth + 1, $maxDepth);
        }
    }

    public function getSectorsVisibleTo(User $user): Collection
    {
        if ($user->hasRole(['super_admin', 'ceo'])) {
            return Sector::all();
        }

        $sector = $user->responsibleSector;
        if ($sector === null) {
            return collect();
        }

        $visible = collect([$sector]);
        return $visible->merge($this->getDescendants($sector));
    }

    public function getSectorsAllocatableTo(User $user): Collection
    {
        if ($user->hasRole('ceo')) {
            return Sector::whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->get();
        }

        $sector = $user->responsibleSector;
        if ($sector === null) {
            return collect();
        }

        return $sector->children()->where('is_active', true)->orderBy('sort_order')->get();
    }

    public function buildTreeArray(Collection $sectors, ?int $parentId = null): array
    {
        $tree = [];

        foreach ($sectors->where('parent_id', $parentId) as $sector) {
            $node = $sector->toArray();
            $node['children'] = $this->buildTreeArray($sectors, $sector->id);
            $tree[] = $node;
        }

        return $tree;
    }
}
