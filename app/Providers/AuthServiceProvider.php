<?php

namespace App\Providers;

use App\Models\Allocation;
use App\Models\Sector;
use App\Policies\AllocationPolicy;
use App\Policies\SectorPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Allocation::class => AllocationPolicy::class,
        Sector::class => SectorPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super_admin')) {
                return true;
            }
        });
    }
}
