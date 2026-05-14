<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverResources(in: base_path('Modules/BookingFutsal/Filament/Resources'), for: 'Modules\BookingFutsal\Filament\Resources')
            ->discoverPages(in: base_path('Modules/BookingFutsal/Filament/Pages'), for: 'Modules\BookingFutsal\Filament\Pages')
            ->discoverResources(in: base_path('Modules/GuruLes/Filament/Resources'), for: 'Modules\GuruLes\Filament\Resources')
            ->discoverPages(in: base_path('Modules/GuruLes/Filament/Pages'), for: 'Modules\GuruLes\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Blog/Filament/Resources'), for: 'Modules\Blog\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Blog/Filament/Pages'), for: 'Modules\Blog\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Maps/Filament/Resources'), for: 'Modules\Maps\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Maps/Filament/Pages'), for: 'Modules\Maps\Filament\Pages')
            ->discoverResources(in: base_path('Modules/CariKos/Filament/Resources'), for: 'Modules\CariKos\Filament\Resources')
            ->discoverPages(in: base_path('Modules/CariKos/Filament/Pages'), for: 'Modules\CariKos\Filament\Pages')
            ->discoverResources(in: base_path('Modules/MembershipGym/Filament/Resources'), for: 'Modules\MembershipGym\Filament\Resources')
            ->discoverPages(in: base_path('Modules/MembershipGym/Filament/Pages'), for: 'Modules\MembershipGym\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Tutorial/Filament/Resources'), for: 'Modules\Tutorial\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Tutorial/Filament/Pages'), for: 'Modules\Tutorial\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Pos/Filament/Resources'), for: 'Modules\Pos\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Pos/Filament/Pages'), for: 'Modules\Pos\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Restaurant/Filament/Resources'), for: 'Modules\Restaurant\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Restaurant/Filament/Pages'), for: 'Modules\Restaurant\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Midtrans/Filament/Resources'), for: 'Modules\Midtrans\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Midtrans/Filament/Pages'), for: 'Modules\Midtrans\Filament\Pages')
            ->discoverResources(in: base_path('Modules/TryoutOnline/Filament/Resources'), for: 'Modules\TryoutOnline\Filament\Resources')
            ->discoverPages(in: base_path('Modules/TryoutOnline/Filament/Pages'), for: 'Modules\TryoutOnline\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Xendit/Filament/Resources'), for: 'Modules\Xendit\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Xendit/Filament/Pages'), for: 'Modules\Xendit\Filament\Pages')
            ->discoverResources(in: base_path('Modules/DynamicForm/Filament/Resources'), for: 'Modules\DynamicForm\Filament\Resources')
            ->discoverPages(in: base_path('Modules/DynamicForm/Filament/Pages'), for: 'Modules\DynamicForm\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Invitation/Filament/Resources'), for: 'Modules\Invitation\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Invitation/Filament/Pages'), for: 'Modules\Invitation\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Donation/Filament/Resources'), for: 'Modules\Donation\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Donation/Filament/Pages'), for: 'Modules\Donation\Filament\Pages')
            ->discoverResources(in: base_path('Modules/AuditLog/Filament/Resources'), for: 'Modules\AuditLog\Filament\Resources')
            ->discoverPages(in: base_path('Modules/AuditLog/Filament/Pages'), for: 'Modules\AuditLog\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Forum/Filament/Resources'), for: 'Modules\Forum\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Forum/Filament/Pages'), for: 'Modules\Forum\Filament\Pages')
            ->discoverResources(in: base_path('Modules/MediaAsset/Filament/Resources'), for: 'Modules\MediaAsset\Filament\Resources')
            ->discoverPages(in: base_path('Modules/MediaAsset/Filament/Pages'), for: 'Modules\MediaAsset\Filament\Pages')
            ->discoverResources(in: base_path('Modules/DashboardBuilder/Filament/Resources'), for: 'Modules\DashboardBuilder\Filament\Resources')
            ->discoverPages(in: base_path('Modules/DashboardBuilder/Filament/Pages'), for: 'Modules\DashboardBuilder\Filament\Pages')
            ->discoverResources(in: base_path('Modules/MediaAsset/Filament/Resources'), for: 'Modules\MediaAsset\Filament\Resources')
            ->discoverPages(in: base_path('Modules/MediaAsset/Filament/Pages'), for: 'Modules\MediaAsset\Filament\Pages')
            ->pages([
                \App\Filament\Pages\DewaFilamentDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->globalSearch(false)
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => \Illuminate\Support\Facades\Blade::render('@stack("styles")')
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): string => \Illuminate\Support\Facades\Blade::render('@stack("scripts")').view('filament.floating-button')->render()
            );
    }
}
