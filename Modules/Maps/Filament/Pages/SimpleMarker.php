<?php

namespace Modules\Maps\Filament\Pages;
use Modules\Maps\Models\Location;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use UnitEnum;
use Filament\Pages\Page;

class SimpleMarker extends Page
{

    protected string $view = 'maps::filament.pages.simple-marker';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Map;

    protected static ?string $navigationLabel = 'Simple Markers';

    protected static ?string $title = 'Simple Markers';

    protected static string | UnitEnum | null $navigationGroup = 'Maps';

    protected static ?int $navigationSort = 2;


    public function getLocations()
    {
        return Location::all()->map(function ($location) {
            return [
                'id' => $location->id,
                'name' => $location->name,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
            ];
        });
    }
}
