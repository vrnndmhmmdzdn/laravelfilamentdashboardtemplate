<?php

namespace Modules\Invitation;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Filament\Facades\Filament;
use Livewire\Livewire;

class InvitationServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        // Merge config
        $this->mergeConfigFrom(__DIR__ . '/Config/invitation.php', 'invitation');
    }

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/Database/Migrations');
        
        // Load views
        $this->loadViewsFrom(__DIR__ . '/Resources/views', 'invitation');
        
        // Register Livewire components
        Livewire::component('invitation-show-invitation', \Modules\Invitation\Livewire\ShowInvitation::class);
        
        // Register routes
        $this->registerRoutes();
        
        // Register Filament Resources and Pages
        if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\Invitation\Filament\Resources\InvitationResource::class,
                ]);
            });
        }
    }

    /**
     * Register routes.
     */
    protected function registerRoutes(): void
    {
        if (file_exists(__DIR__ . '/Routes/web.php')) {
            Route::middleware('web')
                ->group(__DIR__ . '/Routes/web.php');
        }
        
        if (file_exists(__DIR__ . '/Routes/api.php')) {
            Route::middleware('api')
                ->prefix('api')
                ->group(__DIR__ . '/Routes/api.php');
        }
    }
}
