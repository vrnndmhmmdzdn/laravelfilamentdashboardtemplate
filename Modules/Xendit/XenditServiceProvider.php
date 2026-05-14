<?php

namespace Modules\Xendit;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Filament\Facades\Filament;
use Modules\Xendit\Services\XenditService;

class XenditServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        // Merge config
        $this->mergeConfigFrom(__DIR__ . '/Config/xendit.php', 'xendit');
        
        // Register XenditService as singleton
        $this->app->singleton(XenditService::class, function ($app) {
            return new XenditService();
        });
    }

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/Database/Migrations');
        
        // Load views
        $this->loadViewsFrom(__DIR__ . '/Resources/views', 'xendit');
        
        // Register routes
        $this->registerRoutes();
        
        // Register Filament Resources and Pages
        if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\Xendit\Filament\Resources\XenditCredentialResource::class,
                    \Modules\Xendit\Filament\Resources\XenditTransactionResource::class,
                ]);
                
                Filament::registerPages([
                    \Modules\Xendit\Filament\Pages\XenditDemo::class,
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
