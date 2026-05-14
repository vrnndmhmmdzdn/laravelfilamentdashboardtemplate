<?php

namespace Modules\Xendit\Filament\Resources\XenditTransactionResource\Infolists;

use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class XenditTransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaction Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('external_id')
                            ->label('External ID')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('invoice_id')
                            ->label('Invoice ID')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('amount')
                            ->label('Amount')
                            ->money('IDR'),

                        Infolists\Components\TextEntry::make('payment_method')
                            ->label('Payment Method'),

                        Infolists\Components\TextEntry::make('payment_channel')
                            ->label('Payment Channel'),

                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'PENDING' => 'warning',
                                'PAID', 'SETTLED' => 'success',
                                'EXPIRED', 'FAILED' => 'danger',
                                default => 'gray',
                            }),

                        Infolists\Components\TextEntry::make('paid_at')
                            ->label('Paid At')
                            ->dateTime('d M Y H:i:s'),

                        Infolists\Components\TextEntry::make('invoice_url')
                            ->label('Invoice URL')
                            ->copyable()
                            ->url(fn($state) => $state)
                            ->openUrlInNewTab()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Customer Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('id')
                            ->label('Customer')
                            ->formatStateUsing(function ($state, $record) {
                                $customerDetails = $record->customer_details;

                                if (empty($customerDetails))
                                    return '-';

                                $formatted = [];

                                // Direct access untuk keys yang diketahui
                                if (isset($customerDetails['name'])) {
                                    $formatted[] = '<strong>Name:</strong> ' . $customerDetails['name'];
                                }
                                if (isset($customerDetails['email'])) {
                                    $formatted[] = '<strong>Email:</strong> ' . $customerDetails['email'];
                                }
                                if (isset($customerDetails['phone'])) {
                                    $formatted[] = '<strong>Phone:</strong> ' . $customerDetails['phone'];
                                }

                                // Jika tidak ada data yang dikenal, tampilkan semua
                                if (empty($formatted) && \is_array($customerDetails)) {
                                    foreach ($customerDetails as $key => $value) {
                                        if (!\is_numeric($key) && !empty($value)) {
                                            $formatted[] = '<strong>' . ucwords(\str_replace('_', ' ', $key)) . ':</strong> ' . $value;
                                        }
                                    }
                                }

                                return $formatted ? \implode('<br>', $formatted) : '-';
                            })
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Section::make('Item Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('id')
                            ->label('Products')
                            ->formatStateUsing(function ($state, $record) {
                                $itemDetails = $record->item_details;

                                if (empty($itemDetails))
                                    return '-';

                                $items = [];

                                if (\is_array($itemDetails)) {
                                    foreach ($itemDetails as $item) {
                                        // Pastikan $item adalah array dengan keys yang benar
                                        if (\is_array($item)) {
                                            $name = $item['name'] ?? $item['id'] ?? 'Unknown Item';
                                            $quantity = $item['quantity'] ?? 1;
                                            $price = $item['price'] ?? 0;
                                            $total = $price * $quantity;

                                            $items[] = \sprintf(
                                                '<strong>%s</strong> x %s @ Rp %s = Rp %s',
                                                $name,
                                                $quantity,
                                                \number_format($price, 0, ',', '.'),
                                                \number_format($total, 0, ',', '.')
                                            );
                                        }
                                    }
                                }

                                return $items ? \implode('<br>', $items) : '-';
                            })
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Section::make('Raw Response')
                    ->schema([
                        Infolists\Components\TextEntry::make('raw_response')
                            ->label('')
                            ->formatStateUsing(function ($state) {
                                if (!$state)
                                    return '-';
                                return '<pre>' . json_encode(json_decode($state), JSON_PRETTY_PRINT) . '</pre>';
                            })
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}
