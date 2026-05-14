<?php

namespace Modules\Maps;

use Illuminate\Support\ServiceProvider;

class MapsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ... existing code ...
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'maps');
         if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\GuruLes\Filament\Resources\GuruLesResource::class
                ]);
            });
        }
    }
}