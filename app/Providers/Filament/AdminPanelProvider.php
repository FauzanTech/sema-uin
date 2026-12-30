<?php

namespace App\Providers\Filament;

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
            ->login()
            ->profile(isSimple: false) // ganti nama, email, dan kata sandi admin
            ->brandName('SEMA-FSH · Admin')
            ->brandLogo(asset('images/logo-sema.webp'))
            ->brandLogoHeight('2.75rem')
            ->colors([
                // Indigo Senat & Emas Bintang (Tahap 8). Filament membangkitkan skala 50–950 dari hex.
                'primary' => Color::hex('#454F96'),
                'warning' => Color::hex('#D9A21B'),
                'gray' => Color::Slate,
            ])
            ->font('Plus Jakarta Sans')
            ->maxContentWidth('full')
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make('Aspirasi'),
                NavigationGroup::make('Legislasi'),
                NavigationGroup::make('Konten'),
                NavigationGroup::make('Organisasi'),
                NavigationGroup::make('Sistem')->collapsed(),
            ])
            ->databaseNotifications(false)
            ->globalSearch(false)
            ->darkMode(true)
            ->favicon(asset('favicon.ico'))
            ->renderHook('panels::user-menu.before', fn () => view('filament.tautan-situs'))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
