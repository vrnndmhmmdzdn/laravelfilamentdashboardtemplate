<?php

namespace Modules\Xendit\Filament\Resources\XenditTransactionResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Xendit\Filament\Resources\XenditTransactionResource;
use Modules\Xendit\Services\XenditService;
use Modules\Xendit\Models\XenditCredential;
use Modules\Xendit\Models\XenditTransaction;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class CreateXenditTransaction extends CreateRecord
{
    protected static string $resource = XenditTransactionResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // Generate external ID jika belum ada
        if (empty($data['external_id'])) {
            $data['external_id'] = 'INV-' . strtoupper(Str::random(10)) . '-' . time();
        }

        // Ambil credential yang dipilih atau aktif
        $credential = null;
        if (!empty($data['xendit_credential_id'])) {
            $credential = XenditCredential::find($data['xendit_credential_id']);
        } else {
            $credential = XenditCredential::getActiveCredential();
        }

        if (!$credential) {
            Notification::make()
                ->title('Error')
                ->body('Tidak ada credential Xendit yang aktif. Silakan aktifkan credential terlebih dahulu.')
                ->danger()
                ->send();

            $this->halt();
        }

        try {
            // Inisialisasi Xendit Service
            $xenditService = new XenditService($credential);

            // Prepare item details
            $itemDetails = [];
            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    $itemDetails[] = [
                        'name' => $item['name'] ?? 'Item',
                        'quantity' => $item['quantity'] ?? 1,
                        'price' => $item['price'] ?? 0,
                        'category' => $item['category'] ?? 'product',
                    ];
                }
            } else {
                // Default item jika tidak ada
                $itemDetails[] = [
                    'name' => $data['item_name'] ?? 'Sample Payment',
                    'quantity' => 1,
                    'price' => $data['amount'],
                    'category' => 'product',
                ];
            }

            // Prepare customer details
            $customerDetails = [
                'name' => $data['customer_name'] ?? 'Customer',
                'email' => $data['customer_email'] ?? 'customer@example.com',
                'phone' => $data['customer_phone'] ?? '08123456789',
            ];

            // Additional params
            $additionalParams = [
                'description' => 'Payment for ' . $data['external_id'],
                'currency' => 'IDR',
            ];

            // Create Invoice via service (this creates the record in DB)
            $transaction = $xenditService->createInvoice(
                externalId: $data['external_id'],
                amount: $data['amount'],
                itemDetails: $itemDetails,
                customerDetails: $customerDetails,
                additionalParams: $additionalParams
            );

            Notification::make()
                ->title('Invoice Created')
                ->body('Invoice berhasil dibuat. Redirecting ke Xendit payment...')
                ->success()
                ->send();

            // Return transaction yang sudah dibuat oleh service
            return $transaction;
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error Creating Invoice')
                ->body($e->getMessage())
                ->danger()
                ->send();

            $this->halt();
        }
    }

    protected function getRedirectUrl(): string
    {
        // Redirect ke view page dengan parameter untuk trigger payment
        return $this->getResource()::getUrl('view', ['record' => $this->record->id]) . '?show_payment=1';
    }
}
