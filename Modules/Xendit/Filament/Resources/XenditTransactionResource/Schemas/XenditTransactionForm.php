<?php

namespace Modules\Xendit\Filament\Resources\XenditTransactionResource\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Modules\Xendit\Models\XenditCredential;

class XenditTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sample Transaction (Demo)')
                    ->description('Buat sample transaction untuk testing Xendit payment gateway')
                    ->schema([
                        Select::make('xendit_credential_id')
                            ->label('Xendit Credential')
                            ->options(XenditCredential::where('is_active', true)->pluck('name', 'id'))
                            ->default(fn() => XenditCredential::getActiveCredential()?->id)
                            ->required()
                            ->helperText('Pilih credential Xendit yang akan digunakan')
                            ->hiddenOn('edit'),

                        TextInput::make('external_id')
                            ->label('External ID (Optional)')
                            ->placeholder('Kosongkan untuk auto-generate')
                            ->maxLength(255)
                            ->helperText('External ID akan di-generate otomatis jika dikosongkan')
                            ->hiddenOn('edit'),

                        TextInput::make('amount')
                            ->label('Total Amount')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(1)
                            ->default(100000)
                            ->disabled()
                            ->dehydrated()
                            ->helperText('Total amount yang akan dibayar (dihitung otomatis dari items)')
                            ->reactive()
                            ->hiddenOn('edit'),
                    ])
                    ->columns(2)
                    ->hiddenOn('edit'),

                Section::make('Customer Information')
                    ->description('Informasi customer untuk transaction')
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Customer Name')
                            ->required()
                            ->default('Sample Customer')
                            ->maxLength(255)
                            ->hiddenOn('edit'),

                        TextInput::make('customer_email')
                            ->label('Customer Email')
                            ->email()
                            ->required()
                            ->default('customer@example.com')
                            ->maxLength(255)
                            ->hiddenOn('edit'),

                        TextInput::make('customer_phone')
                            ->label('Customer Phone')
                            ->tel()
                            ->required()
                            ->default('08123456789')
                            ->maxLength(20)
                            ->hiddenOn('edit'),
                    ])
                    ->columns(3)
                    ->hiddenOn('edit'),

                Section::make('Item Details')
                    ->description('Daftar produk/item yang akan dibeli (amount akan dihitung otomatis)')
                    ->schema([
                        Repeater::make('items')
                            ->label('Products')
                            ->table([
                                TableColumn::make('Product Name'),
                                TableColumn::make('Qty')->width('100px'),
                                TableColumn::make('Price')->width('150px'),
                                TableColumn::make('Subtotal')->width('150px'),
                            ])
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->default('Sample Product'),

                                TextInput::make('quantity')
                                    ->required()
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $quantity = (float) ($state ?? 0);
                                        $price = (float) ($get('price') ?? 0);
                                        $set('subtotal', $quantity * $price);
                                    }),

                                TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(100000)
                                    ->minValue(0)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $price = (float) ($state ?? 0);
                                        $quantity = (float) ($get('quantity') ?? 0);
                                        $set('subtotal', $quantity * $price);
                                    }),

                                TextInput::make('subtotal')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(function (callable $get) {
                                        $quantity = (float) ($get('quantity') ?? 1);
                                        $price = (float) ($get('price') ?? 100000);
                                        return $quantity * $price;
                                    }),
                            ])
                            ->defaultItems(1)
                            ->addActionLabel('Add Product')
                            ->reorderable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Calculate total amount from all items
                                $total = 0;
                                if (\is_array($state)) {
                                    foreach ($state as $item) {
                                        $quantity = (float) ($item['quantity'] ?? 0);
                                        $price = (float) ($item['price'] ?? 0);
                                        $total += $quantity * $price;
                                    }
                                }
                                $set('amount', $total);
                            })
                            ->hiddenOn('edit'),
                    ])
                    ->hiddenOn('edit'),

                // View mode fields (for edit/view pages)
                Section::make('Transaction Details')
                    ->schema([
                        TextInput::make('external_id')
                            ->label('External ID')
                            ->disabled()
                            ->visibleOn('edit'),

                        TextInput::make('invoice_id')
                            ->label('Invoice ID')
                            ->disabled()
                            ->visibleOn('edit'),

                        TextInput::make('amount')
                            ->label('Amount')
                            ->disabled()
                            ->prefix('Rp')
                            ->visibleOn('edit'),

                        TextInput::make('payment_method')
                            ->label('Payment Method')
                            ->disabled()
                            ->visibleOn('edit'),

                        TextInput::make('payment_channel')
                            ->label('Payment Channel')
                            ->disabled()
                            ->visibleOn('edit'),

                        TextInput::make('status')
                            ->label('Status')
                            ->disabled()
                            ->visibleOn('edit'),
                    ])
                    ->columns(2)
                    ->visibleOn('edit'),
            ])->columns(1);
    }
}
