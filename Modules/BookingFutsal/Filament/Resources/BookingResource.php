<?php

namespace Modules\BookingFutsal\Filament\Resources;

use Modules\BookingFutsal\Filament\Resources\Pages\CreateBooking;
use Modules\BookingFutsal\Filament\Resources\Pages\EditBooking;
use Modules\BookingFutsal\Filament\Resources\Pages\ListBookings;
use Modules\BookingFutsal\Filament\Resources\Schemas\BookingForm;
use Modules\BookingFutsal\Filament\Resources\Tables\BookingsTable;
use Modules\BookingFutsal\Models\Booking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use UnitEnum;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'booking';

    protected static ?string $navigationLabel = 'CRUD Booking';

    protected static string | UnitEnum | null $navigationGroup = 'Booking Futsal';

    public static function form(Schema $schema): Schema
    {
        return BookingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'edit' => EditBooking::route('/{record}/edit'),
        ];
    }
}
