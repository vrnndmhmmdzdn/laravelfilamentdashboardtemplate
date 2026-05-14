<?php

namespace Modules\TryoutOnline\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Illuminate\Support\Facades\Auth;

class TryoutRanking extends Page
{
    protected string $view = 'tryout-online::filament.pages.tryout-ranking';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'Ranking';

    protected static string | UnitEnum | null $navigationGroup = 'Try Out';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'tryout-ranking';

    protected static ?string $title = 'Ranking Try Out';

    public $selectedPackageId = null;

    public function mount()
    {
        // Default ke paket pertama yang aktif
        $firstPackage = TryoutPackage::where('is_active', true)->first();
        if ($firstPackage) {
            $this->selectedPackageId = $firstPackage->id;
        }
    }

    public function selectPackage($packageId)
    {
        $this->selectedPackageId = $packageId;
    }

    public function getAvailablePackagesProperty()
    {
        return TryoutPackage::where('is_active', true)
            ->orderBy('title')
            ->get();
    }

    public function getSelectedPackageProperty()
    {
        if (!$this->selectedPackageId) {
            return null;
        }
        return TryoutPackage::find($this->selectedPackageId);
    }

    public function getRankingsProperty()
    {
        if (!$this->selectedPackageId) {
            return collect();
        }

        return TryoutUserTryout::with('user')
            ->where('tryout_package_id', $this->selectedPackageId)
            ->where('status', 'completed')
            ->orderByDesc('total_score')
            ->orderBy('finished_at')
            ->get()
            ->map(function ($tryout, $index) {
                $tryout->rank = $index + 1;
                return $tryout;
            });
    }

    public function getCurrentUserRankProperty()
    {
        if (!$this->selectedPackageId) {
            return null;
        }

        $userId = Auth::id();
        $rankings = $this->rankings;
        
        return $rankings->first(function ($tryout) use ($userId) {
            return $tryout->user_id == $userId;
        });
    }

    public function getCurrentUserBestTryoutProperty()
    {
        if (!$this->selectedPackageId) {
            return null;
        }

        return TryoutUserTryout::where('tryout_package_id', $this->selectedPackageId)
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->orderByDesc('total_score')
            ->first();
    }
}

