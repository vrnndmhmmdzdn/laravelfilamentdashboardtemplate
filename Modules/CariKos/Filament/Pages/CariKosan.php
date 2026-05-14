<?php

namespace Modules\CariKos\Filament\Pages;

use Modules\CariKos\Models\Kosan;
use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Livewire\WithPagination;


class CariKosan extends Page
{
    use WithPagination;

    protected string $view = 'cari-kos::filament.pages.cari-kosan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::MapPin;

    protected static ?string $navigationLabel = 'Cari Kosan';

    protected static string | UnitEnum | null $navigationGroup = 'Cari Kosan';

    protected static ?int $navigationSort = 8;

    protected static ?string $title = 'Cari Kosan';

    // Properties for search and filters
    public $search = '';
    public $selectedKota = '';
    public $minHarga = '';
    public $maxHarga = '';
    public $minKamar = '';
    public $selectedKosan = null;
    public $showDetail = false;
    
    // Map properties
    public $mapCenter = [-6.200000, 106.816666];
    public $mapZoom = 12;
    
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedKota' => ['except' => ''],
        'minHarga' => ['except' => ''],
        'maxHarga' => ['except' => ''],
        'minKamar' => ['except' => ''],
    ];

    public function mount()
    {
        // Set default map center to Jakarta
        $this->mapCenter = [-6.200000, 106.816666];
    }

    public function updatedSearch()
    {
        $this->resetPage();
        $this->updateMapMarkers();
    }

    public function updatedSelectedKota()
    {
        $this->resetPage();
        $this->updateMapCenter();
        $this->updateMapMarkers();
    }

    public function updatedMinHarga()
    {
        $this->resetPage();
        $this->updateMapMarkers();
    }

    public function updatedMaxHarga()
    {
        $this->resetPage();
        $this->updateMapMarkers();
    }

    public function updatedMinKamar()
    {
        $this->resetPage();
        $this->updateMapMarkers();
    }

    public function updateMapMarkers()
    {
        $this->dispatch('update-map-markers', kosans: $this->allKosansForMap->toArray());
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedKota = '';
        $this->minHarga = '';
        $this->maxHarga = '';
        $this->minKamar = '';
        $this->resetPage();
        $this->updateMapMarkers();
    }

    public function showKosanDetail($kosanId)
    {
        $this->selectedKosan = Kosan::find($kosanId);
        $this->showDetail = true;
        $this->dispatch('show-kosan-detail', kosan: $this->selectedKosan->toArray());
    }

    public function closeDetail()
    {
        $this->showDetail = false;
        $this->selectedKosan = null;
    }

    public function updateMapCenter()
    {
        $coordinates = [
            'Jakarta Pusat' => [-6.1745, 106.8227],
            'Jakarta Selatan' => [-6.2615, 106.8106],
            'Jakarta Timur' => [-6.2250, 106.9004],
            'Jakarta Barat' => [-6.1352, 106.7606],
            'Jakarta Utara' => [-6.1388, 106.8650],
        ];

        if (isset($coordinates[$this->selectedKota])) {
            $this->mapCenter = $coordinates[$this->selectedKota];
            $this->dispatch('update-map-center', center: $this->mapCenter);
        }
    }

    public function getKosansProperty()
    {
        $query = Kosan::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('alamat', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedKota) {
            $query->where('kota', $this->selectedKota);
        }

        if ($this->minHarga) {
            $query->where('harga', '>=', $this->minHarga);
        }

        if ($this->maxHarga) {
            $query->where('harga', '<=', $this->maxHarga);
        }

        if ($this->minKamar) {
            $query->where('jumlah_kamar', '>=', $this->minKamar);
        }

        return $query->orderBy('created_at', 'desc')->paginate(12);
    }

    public function getKotaOptionsProperty()
    {
        return Kosan::distinct('kota')->pluck('kota')->sort()->values();
    }

    public function getAllKosansForMapProperty()
    {
        $query = Kosan::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        // Apply same filters as main query
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('alamat', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedKota) {
            $query->where('kota', $this->selectedKota);
        }

        if ($this->minHarga) {
            $query->where('harga', '>=', $this->minHarga);
        }

        if ($this->maxHarga) {
            $query->where('harga', '<=', $this->maxHarga);
        }

        if ($this->minKamar) {
            $query->where('jumlah_kamar', '>=', $this->minKamar);
        }

        return $query->get();
    }

    public function getRandomKosanImage($kosanId)
    {
        $images = [
            'https://plus.unsplash.com/premium_photo-1676823553207-758c7a66e9bb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cm9vbXxlbnwwfHwwfHx8MA%3D%3D',
            'https://images.unsplash.com/photo-1554995207-c18c203602cb?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cm9vbXxlbnwwfHwwfHx8MA%3D%3D',
            'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cm9vbXxlbnwwfHwwfHx8MA%3D%3D',
            'https://images.unsplash.com/photo-1631049421450-348ccd7f8949?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8cm9vbXxlbnwwfHwwfHx8MA%3D%3D'
        ];
        
        return $images[$kosanId % count($images)];
    }
}