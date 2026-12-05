<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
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
            ->path(config('soulensis.admin.path', 'admin'))
            ->login()
            ->brandName('Soulensis Admin')
            ->brandLogo(asset('images/logo-wordmark.png'))
            ->darkModeBrandLogo(asset('images/logo-wordmark-white.png'))
            ->brandLogoHeight('1.75rem')
            // Light liquid-glass styling + bigger login wordmark.
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): string => view('filament.admin-glass')->render())
            ->favicon(asset('favicon-32.png'))
            // Sidebar can be collapsed to an icon rail (toggle button next to the logo).
            ->sidebarCollapsibleOnDesktop()
            ->collapsedSidebarWidth('6rem')
            ->colors([
                // Ink-black primary to match the storefront (buttons use 600, hover 500).
                'primary' => array_replace(Color::Neutral, [500 => 'oklch(0.32 0 0)', 600 => 'oklch(0.2 0 0)', 700 => 'oklch(0.16 0 0)']),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            // Store widgets are discovered from app/Filament/Widgets (account menu is in the top bar).
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
