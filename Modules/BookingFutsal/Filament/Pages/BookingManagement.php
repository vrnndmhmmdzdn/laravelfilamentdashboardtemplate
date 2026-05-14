<?php

namespace Modules\BookingFutsal\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class BookingManagement extends Page
{
    protected string $view = 'booking-futsal::filament.pages.booking-management';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Trophy;

    protected static ?string $navigationLabel = 'Booking Management';

    protected static string | UnitEnum | null $navigationGroup = 'Booking Futsal';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Booking Management';

    protected static ?string $slug = 'booking-management';

    public function getTitle(): string
    {
        return 'Booking Management - Admin Lapangan Futsal';
    }

    public function getHeading(): string
    {
        return 'Booking Management';
    }

    public function getSubheading(): ?string
    {
        return 'Kelola booking customer untuk lapangan futsal';
    }
}