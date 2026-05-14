<?php

namespace Modules\Xendit\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Modules\Xendit\Services\XenditService;
use Modules\Xendit\Models\XenditCredential;
use UnitEnum;

class XenditDemo extends Page
{
    protected string $view = 'xendit::filament.pages.xendit-demo';

    public ?string $currentOrderId = null;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Xendit Demo';

    protected static string|UnitEnum|null $navigationGroup = 'Xendit';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Xendit Payment Demo';

    protected static ?string $slug = 'xendit-demo';

    public array $products = [
        [
            'id' => 'BOOK-001',
            'name' => 'Laravel Mastery',
            'description' => 'Buku panduan lengkap menguasai Laravel dari dasar hingga advanced',
            'price' => 150000,
            'image' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400',
        ],
        [
            'id' => 'BOOK-002',
            'name' => 'Vue.js Complete Guide',
            'description' => 'Panduan komprehensif Vue.js untuk developer modern',
            'price' => 175000,
            'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400',
        ],
        [
            'id' => 'BOOK-003',
            'name' => 'Filament Premium',
            'description' => 'Tutorial lengkap membangun admin panel dengan Filament PHP',
            'price' => 200000,
            'image' => 'https://images.unsplash.com/photo-1589998059171-988d887df646?w=400',
        ],
    ];

    public function mount(): void
    {
        $credential = XenditCredential::where('is_active', true)->first();
        
        if (!$credential) {
            Notification::make()
                ->title('Xendit Credential Tidak Ditemukan')
                ->body('Silakan tambahkan credential Xendit terlebih dahulu.')
                ->warning()
                ->persistent()
                ->send();
        }
    }

    public function buyProduct(string $productId): void
    {
        $product = collect($this->products)->firstWhere('id', $productId);
        
        if (!$product) {
            Notification::make()
                ->title('Produk Tidak Ditemukan')
                ->danger()
                ->send();
            return;
        }

        try {
            $xenditService = app(XenditService::class);
            
            $externalId = 'DEMO-' . time() . '-' . rand(1000, 9999);
            
            $itemDetails = [
                [
                    'name' => $product['name'],
                    'quantity' => 1,
                    'price' => $product['price'],
                ],
            ];
            
            $customerDetails = [
                'given_names' => 'Demo User',
                'email' => 'demo@example.com',
                'mobile_number' => '+628123456789',
            ];
            
            $transaction = $xenditService->createInvoice(
                $externalId,
                $product['price'],
                $itemDetails,
                $customerDetails
            );
            
            $this->currentOrderId = $externalId;
            
            // Redirect to Xendit invoice URL
            $this->dispatch('openXenditInvoice', [
                'invoiceUrl' => $transaction->invoice_url,
                'externalId' => $externalId,
            ]);
                
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal Membuat Transaksi')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function closePayment(): void
    {
        // Called from JS when payment is closed
    }

    /**
     * Check transaction status from Xendit API and update database
     */
    public function checkTransactionStatus(string $externalId): void
    {
        try {
            // Small delay to ensure Xendit has processed the transaction
            usleep(500000); // 0.5 second
            
            $xenditService = app(XenditService::class);
            $transaction = \Modules\Xendit\Models\XenditTransaction::where('external_id', $externalId)->first();
            
            if ($transaction) {
                $status = $xenditService->getInvoiceStatus($transaction->invoice_id);
                
                \Illuminate\Support\Facades\Log::info('Xendit Status Check', [
                    'external_id' => $externalId,
                    'status' => $status,
                ]);
                
                $updateData = [
                    'status' => $status['status'] ?? 'PENDING',
                    'payment_method' => $status['payment_method'] ?? null,
                    'payment_channel' => $status['payment_channel'] ?? null,
                    'paid_at' => isset($status['paid_at']) 
                        ? date('Y-m-d H:i:s', strtotime($status['paid_at'])) 
                        : null,
                    'raw_response' => json_encode($status),
                ];
                
                $transaction->update($updateData);
                
                $statusText = match($status['status'] ?? 'PENDING') {
                    'PAID', 'SETTLED' => 'Berhasil',
                    'PENDING' => 'Pending',
                    'EXPIRED', 'FAILED' => 'Gagal/Kadaluarsa',
                    default => ucfirst($status['status'] ?? 'Unknown'),
                };
                
                Notification::make()
                    ->title('Status Transaksi: ' . $statusText)
                    ->body('External ID: ' . $externalId)
                    ->success()
                    ->send();
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Status check failed', [
                'external_id' => $externalId,
                'error' => $e->getMessage(),
            ]);
            
            Notification::make()
                ->title('Cek Status Gagal')
                ->body('Status akan diupdate via webhook. External ID: ' . $externalId)
                ->warning()
                ->send();
        }
    }
}
