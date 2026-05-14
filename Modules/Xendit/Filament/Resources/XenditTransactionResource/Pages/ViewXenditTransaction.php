<?php

namespace Modules\Xendit\Filament\Resources\XenditTransactionResource\Pages;

use Modules\Xendit\Filament\Resources\XenditTransactionResource;
use Filament\Resources\Pages\ViewRecord;
use Modules\Xendit\Services\XenditService;
use Filament\Actions;
use Filament\Actions\Action;

class ViewXenditTransaction extends ViewRecord
{
    protected static string $resource = XenditTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('payNow')
                ->label('Pay Now')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->visible(fn() => $this->record->invoice_url && in_array($this->record->status, ['PENDING', null]))
                ->url(fn() => $this->record->invoice_url)
                ->openUrlInNewTab(),

            Action::make('refreshStatus')
                ->label('Refresh Status')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->visible(fn() => $this->record->invoice_id && in_array($this->record->status, ['PENDING']))
                ->action(function () {
                    try {
                        $xenditService = new XenditService($this->record->credential);
                        $invoiceData = $xenditService->getInvoiceById($this->record->invoice_id);

                        $this->record->update([
                            'status' => $invoiceData['status'] ?? 'PENDING',
                            'payment_method' => $invoiceData['payment_method'] ?? null,
                            'payment_channel' => $invoiceData['payment_channel'] ?? null,
                            'paid_at' => isset($invoiceData['paid_at']) ? date('Y-m-d H:i:s', strtotime($invoiceData['paid_at'])) : null,
                            'raw_response' => json_encode($invoiceData),
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Status Updated')
                            ->body('Transaction status has been refreshed')
                            ->success()
                            ->send();

                        $this->fillForm();
                    } catch (\Exception $e) {
                        \Filament\Notifications\Notification::make()
                            ->title('Error')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
