<?php

namespace Modules\Maps\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class AddressPicker extends Page
{
    protected string $view = 'maps::filament.pages.address-picker';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArrowDownCircle;

    protected static ?string $navigationLabel = 'Address Picker';

    protected static string | UnitEnum | null $navigationGroup = 'Maps';

    protected static ?int $navigationSort = 7;
}
