<?php

namespace Modules\GuruLes\Filament\Pages;

use Modules\GuruLes\Models\GuruLes as GuruLesModel; 
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use BackedEnum;
use UnitEnum;
use Filament\Support\Icons\Heroicon;
use Livewire\WithPagination;

class CariGuruLes extends Page
{
    use WithPagination;
    protected string $view = 'guru-les::filament.pages.cari-guru-les';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static ?string $navigationLabel = 'Cari Guru Les';

    protected static string | UnitEnum | null $navigationGroup = 'Cari Guru Les';

    protected static ?int $navigationSort = 9;

    protected static ?string $title = 'Cari Guru Les';

    public $search = '';
    public $selectedSubject = '';
    public $latitude = null;
    public $longitude = null;
    public $radius = 5; // default 5km
    public $showMap = true;
    public $selectedGuru = null;
    public $showGuruDetail = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedSubject' => ['except' => ''],
        'latitude' => ['except' => null],
        'longitude' => ['except' => null],
        'radius' => ['except' => 5],
    ];

    public function mount()
    {
        // Initialize default values if needed
    }

    public function updatedSearch()
    {
        $this->dispatch('update-guru-markers');
    }

    public function updatedSelectedSubject()
    {
        $this->dispatch('update-guru-markers');
    }

    public function updatedRadius()
    {
        $this->dispatch('update-guru-markers');
    }

    public function updatedLatitude()
    {
        $this->dispatch('update-guru-markers');
    }

    public function updatedLongitude()
    {
        $this->dispatch('update-guru-markers');
    }

    public function setLocation($lat, $lng)
    {
        $this->latitude = $lat;
        $this->longitude = $lng;
        $this->dispatch('update-guru-markers');
    }

    public function clearLocation()
    {
        $this->latitude = null;
        $this->longitude = null;
        $this->search = '';
        $this->selectedSubject = '';
        $this->radius = 5;
        $this->dispatch('update-guru-markers');
    }

    public function toggleMap()
    {
        $this->showMap = !$this->showMap;
        $this->dispatch('map-toggled');
    }

    public function selectGuru($guruId)
    {
        $this->selectedGuru = GuruLesModel::find($guruId);
        
        $this->showGuruDetail = true;

        $this->dispatch('open-modal', id: 'guru-detail-modal');
    }

    public function closeGuruDetail()
    {
        $this->selectedGuru = null;
        $this->showGuruDetail = false;
    }

    public function getSubjectsProperty()
    {
        return GuruLesModel::distinct('subject')
            ->pluck('subject')
            ->sort()
            ->values();
    }

    public function getGuruLesProperty()
    {
        $query = GuruLesModel::query();

        // Search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('subject', 'like', '%' . $this->search . '%');
            });
        }

        // Subject filter
        if ($this->selectedSubject) {
            $query->where('subject', $this->selectedSubject);
        }

        // Location-based filter
        if ($this->latitude && $this->longitude) {
            $query->whereNotNull('latitude')
                  ->whereNotNull('longitude')
                  ->whereRaw("
                      (6371 * acos(cos(radians(?)) 
                      * cos(radians(latitude)) 
                      * cos(radians(longitude) - radians(?)) 
                      + sin(radians(?)) 
                      * sin(radians(latitude)))) <= ?
                  ", [$this->latitude, $this->longitude, $this->latitude, $this->radius])
                  ->selectRaw("
                      *,
                      (6371 * acos(cos(radians(?)) 
                      * cos(radians(latitude)) 
                      * cos(radians(longitude) - radians(?)) 
                      + sin(radians(?)) 
                      * sin(radians(latitude)))) AS distance
                  ", [$this->latitude, $this->longitude, $this->latitude])
                  ->orderBy('distance');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $paginated = $query->paginate(12);

        // Convert to object for easier access in blade
        return (object) [
            'data' => collect($paginated->items()), // Convert to Collection
            'total' => $paginated->total(),
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'has_more_pages' => $paginated->hasMorePages(),
            'has_previous_page' => $paginated->currentPage() > 1,
        ];
    }

    public function getAllGuruForMapProperty()
    {
        $query = GuruLesModel::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        // Apply same filters as main query
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('subject', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedSubject) {
            $query->where('subject', $this->selectedSubject);
        }

        if ($this->latitude && $this->longitude) {
            $query->whereRaw("
                  (6371 * acos(cos(radians(?)) 
                  * cos(radians(latitude)) 
                  * cos(radians(longitude) - radians(?)) 
                  + sin(radians(?)) 
                  * sin(radians(latitude)))) <= ?
              ", [$this->latitude, $this->longitude, $this->latitude, $this->radius])
              ->selectRaw("
                  *,
                  (6371 * acos(cos(radians(?)) 
                  * cos(radians(latitude)) 
                  * cos(radians(longitude) - radians(?)) 
                  + sin(radians(?)) 
                  * sin(radians(latitude)))) AS distance
              ", [$this->latitude, $this->longitude, $this->latitude]);
        }

        return $query->get();
    }

    // Add this method to be called from JavaScript
    public function getAllGuruForMap()
    {
        return $this->allGuruForMap->toArray();
    }

    public function previousPage()
    {
        $currentPage = $this->guruLes->current_page;
        if ($currentPage > 1) {
            $this->gotoPage($currentPage - 1);
        }
    }

    public function nextPage()
    {
        if ($this->guruLes->has_more_pages) {
            $this->gotoPage($this->guruLes->current_page + 1);
        }
    }

    public function gotoPage($page)
    {
        // Reset to page 1 if invalid page number
        if ($page < 1) {
            $page = 1;
        }
        
        // Livewire pagination handling
        $this->setPage($page, 'page');
    }
}