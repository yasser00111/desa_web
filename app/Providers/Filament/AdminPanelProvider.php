<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\BudgetOverview;
use App\Filament\Widgets\CompetitionReadinessOverview;
use App\Filament\Widgets\ServiceRequestStatusChart;
use App\Filament\Widgets\VillageStatsOverview;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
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
            ->brandName('Smart Village Desa Kamiri')
            ->login()
            ->profile()
            ->multiFactorAuthentication([
                AppAuthentication::make()
                    ->recoverable()
                    ->brandName('Desa Kamiri Admin'),
            ])
            ->colors([
                'primary' => Color::hex('#14532D'),
                'success' => Color::hex('#2E7D32'),
                'warning' => Color::hex('#D4A853'),
            ])
            ->navigationGroups([
                NavigationGroup::make('Profil & Pemerintahan'),
                NavigationGroup::make('Data Desa & SID'),
                NavigationGroup::make('Transparansi & Pembangunan'),
                NavigationGroup::make('Pelayanan & PPID'),
                NavigationGroup::make('Potensi & Ekonomi Desa'),
                NavigationGroup::make('Berita, Agenda & Multimedia'),
                NavigationGroup::make('Partisipasi & Asisten'),
                NavigationGroup::make('Sistem & Evaluasi Lomba'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                VillageStatsOverview::class,
                BudgetOverview::class,
                ServiceRequestStatusChart::class,
                CompetitionReadinessOverview::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
