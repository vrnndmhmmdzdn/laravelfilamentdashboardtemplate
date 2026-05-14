# Invitation Module — Quick Setup (with notes)

## Initial Setup
1. Create the `Modules` folder at the project root (same level as `app`).
```bash
mkdir -p Modules
```
2. Copy the module you want into `Modules` (e.g., copy `Modules/Invitation`).

## Composer (PSR-4)
Autoload the module namespace so Composer resolves classes.

File: `composer.json`
```json
{
  "autoload": {
    "psr-4": {
      "Modules\\Invitation\\": "Modules/Invitation/"
    }
  }
}
```
Rebuild autoload:
```bash
composer dump-autoload
```

## Providers
Register the Service Provider so the module's migrations and views load.

File: `bootstrap/providers.php`
```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    Modules\Invitation\InvitationServiceProvider::class,
];
```

## Admin Panel (Filament)
Discover module resources & pages in the admin panel.

File: `app/Providers/Filament/AdminPanelProvider.php`
```php
->discoverResources(in: base_path('modules/Invitation/Filament/Resources'), for: 'Modules\Invitation\Filament\Resources')
->discoverPages(in: base_path('modules/Invitation/Filament/Pages'), for: 'Modules\Invitation\Filament\Pages')
```
Note: The module also registers resources via `InvitationServiceProvider` during `Filament::serving`. Avoid duplicates if using both discovery and provider registration.

## Migrations
Module-only:
```bash
php artisan migrate --path=Modules/Invitation/Database/Migrations
```

## Seeder
Seed sample Invitation data:
```bash
php artisan db:seed --class="Modules\\Invitation\\Database\\Seeders\\InvitationSeeder"
```

DewaFilament by [dewakoding](https://dewakoding.com)
