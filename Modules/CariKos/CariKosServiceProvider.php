<?php

namespace Modules\CariKos;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;

class CariKosServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        
        // Load views
        $this->loadViewsFrom(__DIR__.'/resources/views', 'cari-kos');
        
        // Register Filament Resources and Pages
        if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\CariKos\Filament\Resources\KosanResource::class
                ]);
            });
        }
    }
}