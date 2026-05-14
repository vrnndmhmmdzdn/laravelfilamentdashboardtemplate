<?php

namespace Modules\BookingFutsal;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;

class BookingFutsalServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        
        // Load views
        $this->loadViewsFrom(__DIR__.'/resources/views', 'booking-futsal');
        
        // Register Filament Resources and Pages
        if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\BookingFutsal\Filament\Resources\BookingResource::class
                ]);
            });
        }
    }
}