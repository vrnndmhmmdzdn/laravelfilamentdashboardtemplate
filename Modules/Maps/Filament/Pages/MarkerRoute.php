<?php

namespace Modules\Maps\Filament\Pages;

use Filament\Support\Icons\Heroicon;
use BackedEnum;
use UnitEnum;
use Modules\Maps\Models\Location;
use Filament\Pages\Page;


class MarkerRoute extends Page
{
    protected string $view = 'maps::filament.pages.marker-route';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeAmericas;

    protected static ?string $navigationLabel = 'Marker Route';

    protected static string | UnitEnum | null $navigationGroup = 'Maps';

    protected static ?int $navigationSort = 3;

    public function getLocations()
    {
        // Order by 'sequence' column if exists, otherwise by 'created_at'
        return Location::orderBy('created_at', 'asc')
            ->get()
            ->map(function ($location, $index) {
                return [
                    'id' => $location->id,
                    'name' => $location->name,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'sequence' => $location->sequence ?? ($index + 1),
                    'address' => $location->address ?? '',
                    'visited_at' => $location->visited_at ?? $location->created_at,
                ];
            });
    }

    /**
     * Get route statistics
     *
     * @return array
     */
    public function getRouteStats()
    {
        $locations = $this->getLocations();
        
        return [
            'total_points' => $locations->count(),
            'start_point' => $locations->first()['name'] ?? 'N/A',
            'end_point' => $locations->last()['name'] ?? 'N/A',
        ];
    }

}
