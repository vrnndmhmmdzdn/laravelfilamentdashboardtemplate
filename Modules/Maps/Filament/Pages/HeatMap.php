<?php

namespace Modules\Maps\Filament\Pages;

use Filament\Support\Icons\Heroicon;
use BackedEnum;
use UnitEnum;
use Modules\Maps\Models\Location;
use Filament\Pages\Page;

class HeatMap extends Page
{
    protected string $view = 'maps::filament.pages.heat-map';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Fire;

    protected static ?string $navigationLabel = 'Heat Map';

    protected static ?string $title = 'Heat Map';

    protected static string | UnitEnum | null $navigationGroup = 'Maps';

    protected static ?int $navigationSort = 4;

    /**
     * Get all locations for the heatmap
     *
     * @return \Illuminate\Support\Collection
     */
    public function getLocations()
    {
        return Location::all()->map(function ($location) {
            return [
                'id' => $location->id,
                'name' => $location->name,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                // Anda bisa menambahkan intensity/weight jika ada kolom di database
                'intensity' => $location->intensity ?? 1.0,
            ];
        });
    }

    /**
     * Get heatmap statistics
     *
     * @return array
     */
    public function getHeatmapStats()
    {
        $locations = $this->getLocations();
        
        return [
            'total' => $locations->count(),
            'max_intensity' => $locations->max('intensity') ?? 1.0,
            'avg_intensity' => $locations->avg('intensity') ?? 1.0,
        ];
    }
}
