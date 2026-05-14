# MembershipGym Module — Quick Setup (with notes)

## Initial Setup
1. Create the `Modules` folder at the project root (same level as `app`).
```bash
mkdir -p Modules
```
2. Copy the module into `Modules/MembershipGym`.

## Composer (PSR-4)
Autoload the module namespace so Composer resolves classes.

File: `composer.json`
```json
{
  "autoload": {
    "psr-4": {
      "Modules\\MembershipGym\\": "Modules/MembershipGym/"
    }
  }
}
```
Rebuild autoload:
```bash
composer dump-autoload
```

## Providers
Register the Service Provider so the module’s migrations and views load.

File: `bootstrap/providers.php`
```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    Modules\MembershipGym\MembershipGymServiceProvider::class,
];
```

## Admin Panel (Filament)
Discover module resources & pages in the admin panel.

File: `app/Providers/Filament/AdminPanelProvider.php`
```php
->discoverResources(in: base_path('modules/MembershipGym/Filament/Resources'), for: 'Modules\MembershipGym\Filament\Resources')
->discoverPages(in: base_path('modules/MembershipGym/Filament/Pages'), for: 'Modules\MembershipGym\Filament\Pages')
```
Note: The module also registers resources via `MembershipGymServiceProvider` during `Filament::serving`. Avoid duplicates if using both discovery and provider registration.

## Migrations
Module-only:
```bash
php artisan migrate --path=Modules/MembershipGym/Database/Migrations
```

## Seeder
Seed sample MembershipGym data:
```bash
php artisan db:seed --class="Modules\\MembershipGym\\Database\\Seeders\\MemberSeeder"
php artisan db:seed --class="Modules\\MembershipGym\\Database\\Seeders\\MemberAttendanceSeeder"
```

DewaFilament by [dewakoding](https://dewakoding.com)