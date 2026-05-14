<?php

namespace Modules\BookingFutsal\Filament\Resources\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\BookingFutsal\Models\Booking;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Tim/Pemesan')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('futsal_court')
                    ->label('Lapangan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Lap A' => 'success',
                        'Lap B' => 'info',
                        'Lap C' => 'warning',
                        'Lap D' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                
                TextColumn::make('start_at')
                    ->label('Waktu Mulai')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                
                TextColumn::make('end_at')
                    ->label('Waktu Selesai')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                
                TextColumn::make('duration')
                    ->label('Durasi')
                    ->getStateUsing(fn ($record) => $record->duration . ' jam')
                    ->sortable(false),
                
                TextColumn::make('price')
                    ->label('Harga/Jam')
                    ->money('IDR')
                    ->sortable(),
                
                TextColumn::make('total_price')
                    ->label('Total Harga')
                    ->getStateUsing(fn ($record) => 'Rp ' . number_format($record->total_price, 0, ',', '.'))
                    ->sortable(false),
                
                TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 30) {
                            return null;
                        }
                        return $state;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('futsal_court')
                    ->label('Lapangan')
                    ->options(Booking::FUTSAL_COURTS)
                    ->multiple(),
                
                SelectFilter::make('date_range')
                    ->label('Periode')
                    ->options([
                        'today' => 'Hari Ini',
                        'tomorrow' => 'Besok',
                        'this_week' => 'Minggu Ini',
                        'next_week' => 'Minggu Depan',
                        'this_month' => 'Bulan Ini',
                    ])
                    ->query(function ($query, array $data) {
                        if (!$data['value']) {
                            return $query;
                        }
                        
                        return match ($data['value']) {
                            'today' => $query->whereDate('start_at', today()),
                            'tomorrow' => $query->whereDate('start_at', today()->addDay()),
                            'this_week' => $query->whereBetween('start_at', [
                                now()->startOfWeek(),
                                now()->endOfWeek()
                            ]),
                            'next_week' => $query->whereBetween('start_at', [
                                now()->addWeek()->startOfWeek(),
                                now()->addWeek()->endOfWeek()
                            ]),
                            'this_month' => $query->whereBetween('start_at', [
                                now()->startOfMonth(),
                                now()->endOfMonth()
                            ]),
                            default => $query,
                        };
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('start_at', 'desc');
    }
}
