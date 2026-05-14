<?php

namespace Modules\Maps\Filament\Pages;

use Modules\Maps\Models\Location;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use UnitEnum;

class MarkerCluster extends Page
{

    protected string $view = 'maps::filament.pages.marker-cluster';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeAlt;

    protected static ?string $navigationLabel = 'Markers with Point Cluster';

    protected static ?string $title = 'Markers with Point Cluster';

    protected static string | UnitEnum | null $navigationGroup = 'Maps';

    protected static ?int $navigationSort = 3;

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