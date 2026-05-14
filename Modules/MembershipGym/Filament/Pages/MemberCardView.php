<?php

namespace Modules\MembershipGym\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Modules\MembershipGym\Models\Member;
use Livewire\WithPagination;

class MemberCardView extends Page
{
    use WithPagination;

    protected string $view = 'membership-gym::filament.pages.member-card-view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?string $navigationLabel = 'Member Cards';

    protected static string | UnitEnum | null $navigationGroup = 'Membership Gym';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'member-card-view';

    protected static bool $shouldRegisterNavigation = false;

    // Property untuk menyimpan member ID yang dipilih
    public $memberId = null;
    public $search = '';
    public $packageFilter = '';
    public $perPage = 12;

    protected $queryString = [
        'memberId' => ['except' => null],
        'search' => ['except' => ''],
        'packageFilter' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function mount()
    {
        // Ambil memberId dari query string
        $this->memberId = request()->get('memberId');
        
        // Debug log
        \Log::info('Mount called with memberId from request: ' . $this->memberId);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPackageFilter()
    {
        $this->resetPage();
    }

    public function getMembersProperty()
    {
        // Jika ada memberId, tidak perlu return members collection
        if ($this->memberId) {
            return collect(); // Return empty collection
        }

        // Hanya untuk tampilan all members (tanpa memberId)
        $query = Member::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('uuid', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->packageFilter, function ($query) {
                $query->where('package', $this->packageFilter);
            })
            ->orderBy('created_at', 'desc');

        return $query->paginate(12);
    }

    public function getPackageOptionsProperty()
    {
        return Member::getPackageConfig();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->packageFilter = '';
        $this->memberId = null;
        $this->resetPage();
    }

    public function backToAllMembers()
    {
        $this->memberId = null;
        $this->clearFilters();
    }

    public function generateQrCodeUrl($uuid)
    {
        // Generate QR code URL using a service like qr-server.com
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($uuid);
    }

    public function getSelectedMemberProperty()
    {
        if (!$this->memberId) {
            return null;
        }

        // Debug: Log untuk melihat memberId yang diterima
        \Log::info('Looking for member with ID: ' . $this->memberId);
        
        // Tidak perlu eager load 'package' karena tidak ada relasi package
        $member = Member::where('id', $this->memberId)->first();
            
        // Debug: Log hasil query
        \Log::info('Found member: ' . ($member ? $member->name : 'null'));
        
        return $member;
    }
}