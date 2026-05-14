<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Panel;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class DewaFilamentDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::MapPin;
    protected string $view = 'filament.pages.dewa-filament-dashboard';
    protected static ?string $title = 'DewaFilament Dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?int $navigationSort = 1;

    public static function getSlug(?Panel $panel = null): string
    {
        return 'dashboard';
    }

    public function getViewData(): array
    {
        return [
            'modules' => $this->getModules(),
            'techStack' => $this->getTechStack(),
            'appVersion' => \App\Services\ModuleService::getAppVersion(),
            'appNameWithVersion' => \App\Services\ModuleService::getAppNameWithVersion(),
        ];
    }

    protected function getModules(): array
    {
        return \App\Services\ModuleService::getModules();
    }

    protected function getTechStack(): array
    {
        return [
            [
                'name' => 'Laravel 12',
                'description' => 'Framework PHP modern dengan fitur terdepan untuk pengembangan web',
                'version' => 'v12.x',
                'icon' => 'heroicon-o-code-bracket',
                'color' => 'bg-red-500',
                'docs' => 'https://laravel.com/docs',
                'status' => 'stable'
            ],
            [
                'name' => 'Filament 4',
                'description' => 'Admin panel yang elegan dan powerful untuk Laravel',
                'version' => 'v4.x',
                'icon' => 'heroicon-o-squares-2x2',
                'color' => 'bg-amber-500',
                'docs' => 'https://filamentphp.com/docs',
                'status' => 'stable'
            ],
            [
                'name' => 'Tailwind CSS',
                'description' => 'Framework CSS utility-first untuk desain yang fleksibel',
                'version' => '',
                'icon' => 'heroicon-o-paint-brush',
                'color' => 'bg-cyan-500',
                'docs' => 'https://tailwindcss.com/docs',
                'status' => 'stable'
            ],
            [
                'name' => 'Leaflet JS',
                'description' => 'Library JavaScript untuk peta interaktif yang ringan',
                'version' => '',
                'icon' => 'heroicon-o-map',
                'color' => 'bg-green-500',
                'docs' => 'https://leafletjs.com/reference.html',
                'status' => 'stable'
            ],
            [
                'name' => 'OpenStreetMap',
                'description' => 'Platform peta terbuka dengan data geografis yang akurat',
                'version' => '',
                'icon' => 'heroicon-o-globe-alt',
                'color' => 'bg-blue-500',
                'docs' => 'https://wiki.openstreetmap.org',
                'status' => 'stable'
            ],
        ];
    }
}
