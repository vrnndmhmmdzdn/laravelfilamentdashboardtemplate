<?php

namespace Modules\Xendit\Filament\Resources\XenditTransactionResource\Tables;

use Filament\Actions;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class XenditTransactionTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('external_id')
                    ->label('External ID')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('invoice_id')
                    ->label('Invoice ID')
                    ->searchable()
                    ->toggleable()
                    ->copyable(),

                TextColumn::make('amount')
                    ->label('Amount')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->label('Payment Method')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('payment_channel')
                    ->label('Payment Channel')
                    ->searchable()
                    ->toggleable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'PENDING',
                        'success' => fn($state) => in_array($state, ['PAID', 'SETTLED']),
                        'danger' => fn($state) => in_array($state, ['EXPIRED', 'FAILED']),
                    ])
                    ->formatStateUsing(fn(string $state): string => Str::upper($state)),

                TextColumn::make('credential.name')
                    ->label('Credential')
                    ->toggleable(),

                TextColumn::make('paid_at')
                    ->label('Paid At')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'PENDING' => 'Pending',
                        'PAID' => 'Paid',
                        'SETTLED' => 'Settled',
                        'EXPIRED' => 'Expired',
                        'FAILED' => 'Failed',
                    ]),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Payment Method')
                    ->options([
                        'CREDIT_CARD' => 'Credit Card',
                        'BANK_TRANSFER' => 'Bank Transfer',
                        'EWALLET' => 'E-Wallet',
                        'RETAIL_OUTLET' => 'Retail Outlet',
                        'QRIS' => 'QRIS',
                    ]),

                Tables\Filters\SelectFilter::make('xendit_credential_id')
                    ->label('Credential')
                    ->relationship('credential', 'name'),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    // Tidak ada bulk action untuk keamanan
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
