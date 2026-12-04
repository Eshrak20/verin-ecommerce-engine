<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use Filament\Actions\Action;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\Facades\Blade;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->defaultThemeMode(ThemeMode::System)
            ->darkMode(true)
            ->userMenu()
            ->userMenuItems([
                'account-email' => Action::make('account-email')
                    ->label(fn(): string => filament()->auth()->user()?->email ?? '')
                    ->icon('heroicon-o-envelope')
                    ->disabled()
                    ->color('success'),
            ])
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandName('ilabs360')
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn(): \Illuminate\Contracts\View\View => view(
                    'filament.admin.partials.navbar-user-email'
                ),
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn(): \Illuminate\Contracts\View\View => view(
                    'filament.admin.partials.theme-toggle'
                ),
            )
            ->brandLogo(fn() => view('filament.admin.brand-logo'))
            ->favicon(asset('logo/favicon-dark-32x32.png'))
            ->colors([
                'primary' => Color::Green,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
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
