# Maps Module — Quick Setup Guide

## Initial Setup
1. Create a `Modules` folder in the root project (alongside `app`).
```bash
mkdir -p Modules
```
2. Copy this module to `Modules/Maps`.

## Composer (PSR-4)
Autoload the module namespace so classes are recognized by Composer.

File: `composer.json`
```json
{
  "autoload": {
    "psr-4": {
      "Modules\\Maps\\": "Modules/Maps/"
    }
  }
}
```
Regenerate autoload:
```bash
composer dump-autoload
```

## Providers
Register the Service Provider so module migrations and views are loaded.

File: `bootstrap/providers.php`
```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    Modules\Maps\MapsServiceProvider::class,
];
```

## Admin Panel (Filament)
Discover module resources & pages in the admin panel.

File: `app/Providers/Filament/AdminPanelProvider.php`
```php
->discoverResources(in: base_path('modules/Maps/Filament/Resources'), for: 'Modules\Maps\Filament\Resources')
->discoverPages(in: base_path('modules/Maps/Filament/Pages'), for: 'Modules\Maps\Filament\Pages')
```
Note: The module can also register resources via `MapsServiceProvider` during `Filament::serving`. Avoid duplication if using both discovery and manual registration.

## Migrations
Run module-specific migrations:
```bash
php artisan migrate --path=Modules/Maps/Database/Migrations
```

## Seeder
Seed sample location data:
```bash
php artisan db:seed --class="Modules\\Maps\\Database\\Seeders\\LocationSeeder"
```

DewaFilament by [dewakoding](https://dewakoding.com)