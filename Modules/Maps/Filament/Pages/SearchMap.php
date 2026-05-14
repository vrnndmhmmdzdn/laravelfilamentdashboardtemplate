<?php

namespace Modules\Maps\Filament\Pages;

use Modules\Maps\Models\Location;
use Filament\Pages\Page;
use BackedEnum;
use UnitEnum;
use Filament\Support\Icons\Heroicon;

class SearchMap extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::MagnifyingGlassCircle;

    protected static ?string $navigationLabel = 'Search Map';

    protected static string | UnitEnum | null $navigationGroup = 'Maps';

    protected static ?int $navigationSort = 6;

    protected string $view = 'maps::filament.pages.search-map';

    public $search = '';
    public $centerLat = -6.200000;
    public $centerLng = 106.816666;

    /**
     * Get filtered locations
     *
     * @return \Illuminate\Support\Collection
     */
    public function getFilteredLocations()
    {
        $query = Location::query();

        // Filter by search (name only since no address field)
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        return $query->get()->map(function ($location) {
            return [
                'id' => $location->id,
                'name' => $location->name,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
            ];
        });
    }

    /**
     * Get statistics
     *
     * @return array
     */
    public function getStats()
    {
        $filtered = $this->getFilteredLocations();
        $total = Location::count();
        
        return [
            'total' => $total,
            'filtered' => $filtered->count(),
        ];
    }
}