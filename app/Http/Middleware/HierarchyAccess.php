<?php

namespace App\Http\Middleware;

use App\Services\HierarchyService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HierarchyAccess
{
    public function __construct(
        private HierarchyService $hierarchyService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $sector = $request->route('sector');

        if (!$sector) {
            return $next($request);
        }

        $user = $request->user();

        if ($user->hasRole(['super_admin', 'ceo'])) {
            return $next($request);
        }

        $visibleSectors = $this->hierarchyService->getSectorsVisibleTo($user);

        if (!$visibleSectors->contains('id', $sector->id)) {
            abort(403, 'Access denied to this sector');
        }

        return $next($request);
    }
}
