<?php

namespace Modules\BookingFutsal\Filament\Resources\Schemas;

use Modules\BookingFutsal\Models\Booking;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Tim/Pemesan')
                    ->required()
                    ->maxLength(255),
                
                Select::make('futsal_court')
                    ->label('Lapangan Futsal')
                    ->options(Booking::FUTSAL_COURTS)
                    ->required()
                    ->native(false),
                
                DateTimePicker::make('start_at')
                    ->label('Waktu Mulai')
                    ->required()
                    ->seconds(false),
                
                DateTimePicker::make('end_at')
                    ->label('Waktu Selesai')
                    ->required()
                    ->seconds(false)
                    ->after('start_at'),
                
                TextInput::make('price')
                    ->label('Harga per Jam')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->step(1000)
                    ->minValue(0),
                
                TextInput::make('phone')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->maxLength(20)
                    ->placeholder('081234567890'),
                
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('Catatan tambahan untuk booking ini...'),
            ]);
    }
}
