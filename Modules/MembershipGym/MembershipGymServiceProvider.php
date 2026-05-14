<?php

namespace Modules\MembershipGym;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;

class MembershipGymServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register any bindings
    }

    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        
        // Load views
        $this->loadViewsFrom(__DIR__.'/resources/views', 'membership-gym');
        
        // Register Filament Resources
        if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\MembershipGym\Filament\Resources\MemberResource::class
                ]);
            });
        }
    }
}