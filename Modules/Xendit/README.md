# Xendit Module — Quick Setup (with notes)

## Initial Setup
1. Create the `Modules` folder at the project root (same level as `app`).
```bash
mkdir -p Modules
```
2. Copy the module you want into `Modules` (e.g., copy `Modules/Xendit`).

## Composer (PSR-4)
Autoload the module namespace so Composer resolves classes.

File: `composer.json`
```json
{
  "autoload": {
    "psr-4": {
      "Modules\\Xendit\\": "Modules/Xendit/"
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
    Modules\Xendit\XenditServiceProvider::class,
];
```

## Admin Panel (Filament)
Discover module resources & pages in the admin panel.

File: `app/Providers/Filament/AdminPanelProvider.php`
```php
->discoverResources(in: base_path('Modules/Xendit/Filament/Resources'), for: 'Modules\Xendit\Filament\Resources')
->discoverPages(in: base_path('Modules/Xendit/Filament/Pages'), for: 'Modules\Xendit\Filament\Pages')
```
Note: The module also registers resources via `XenditServiceProvider` during `Filament::serving`. Avoid duplicates if using both discovery and provider registration.

## Migrations
Module-only:
```bash
php artisan migrate --path=Modules/Xendit/Database/Migrations
```

## Seeder
Seed sample Xendit credential:
```bash
php artisan db:seed --class="Modules\\Xendit\\Database\\Seeders\\XenditSeeder"
```

## Configuration
All configuration is done via **Filament Admin Panel**:
1. Navigate to **Xendit > Xendit Credentials**
2. Add your Xendit credentials (API Key, Public Key, Webhook Token)
3. Set credential as **Active**

## Demo Mode
For production demos, enable demo mode to lock credentials:

File: `.env`
```env
XENDIT_DEMO_MODE=true
```

When enabled:
- Existing credentials cannot be edited via admin panel
- Shows warning message to users
- Prevents accidental credential changes in production demo

## Usage

### Create Invoice
```php
use Modules\Xendit\Services\XenditService;

$xenditService = app(XenditService::class);

$transaction = $xenditService->createInvoice(
    externalId: 'ORDER-' . time(),
    amount: 100000,
    itemDetails: [
        ['name' => 'Product', 'quantity' => 1, 'price' => 100000]
    ],
    customerDetails: [
        'email' => 'john@example.com',
        'phone' => '08123456789'
    ]
);

return redirect($transaction->invoice_url);
```

### Get Invoice by ID
```php
$invoice = $xenditService->getInvoiceById('invoice-id-123');
```

### Get Invoice Status
```php
$status = $xenditService->getInvoiceStatus('ORDER-123456');
```

### Expire Invoice
```php
$xenditService->expireInvoice('invoice-id-123');
```

## Routes
- `POST /xendit/callback` - Webhook callback handler
- `GET /xendit/success` - Payment success redirect
- `GET /xendit/failure` - Payment failure redirect

## Invoice Status

Xendit invoice statuses:

| Status | Description |
|--------|-------------|
| `PENDING` | Invoice created, awaiting payment |
| `PAID` | Payment completed successfully |
| `EXPIRED` | Invoice expired (24 hours by default) |
| `SETTLED` | Payment settled to merchant account |

**Note:** Configure webhook URL in Xendit Dashboard to receive real-time payment notifications. The webhook ensures immediate status updates when customer completes payment.

DewaFilament by [dewakoding](https://dewakoding.com)
