<?php

namespace App\Providers\Filament;

use AloongJerr\Accounting\AccountingPlugin;
use App\Facades\Bazride;
use App\Filament\Provider\Pages\Auth\ProviderInformationRegister;
use App\Filament\Provider\Pages\Auth\ProviderRegister;
use App\Http\Middleware\Provider\PendingProviderInformation;
use App\Http\Middleware\Provider\PendingTncAcceptance;
use App\Models\Agency;
use CraftForge\FilamentLanguageSwitcher\FilamentLanguageSwitcherPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
use Jeffgreco13\FilamentBreezy\BreezyCore;
use Waguilar\FilamentGuardian\FilamentGuardianPlugin;
use Wezlo\FilamentModalNotifications\FilamentModalNotificationsPlugin;

class ProviderPanelProvider extends PanelProvider
{
    const ROLE_NAME = 'provider';

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('provider')
            ->domain(Bazride::generateSubDomain('provider'))
            ->path('')
            ->viteTheme('resources/css/filament/provider/theme.css')
            ->font('Poppins')
            ->brandLogo(storage_assets()->url('logo/logo-light.png'))
            ->darkModeBrandLogo(storage_assets()->url('logo/logo-dark.png'))
            ->brandLogoHeight('2rem')
            ->authGuard('web')
            ->login()
            ->registration(ProviderRegister::class)
            ->passwordReset()
            ->emailVerification()
            ->emailChangeVerification()
            ->colors([
                'danger' => Color::Rose,
                'gray' => Color::Gray,
                'info' => Color::Sky,
                'primary' => Color::Teal,
                'success' => Color::Green,
                'warning' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Provider/Resources'), for: 'App\Filament\Provider\Resources')
            ->discoverPages(in: app_path('Filament/Provider/Pages'), for: 'App\Filament\Provider\Pages')
            ->pages([
                Dashboard::class,
                ProviderInformationRegister::class
            ])
            ->discoverWidgets(in: app_path('Filament/Provider/Widgets'), for: 'App\Filament\Provider\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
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
                PendingProviderInformation::class,
            ])
            ->plugins([
                FilamentLanguageSwitcherPlugin::make()
                    ->locales([
                        ['code' => 'en', 'name' => 'English', 'flag' => 'gb'],
                        ['code' => 'ms', 'name' => 'Bahasa Malaysia', 'flag' => 'my'],
                    ])
                    ->showOnAuthPages(),
                FilamentGuardianPlugin::make()
                    ->registerNavigation(false),
                BreezyCore::make()
                    ->myProfile(
                        hasAvatars: true, // Enables the avatar upload form component (default = false)
                        slug: 'profile' // Sets the slug for the profile page (default = 'my-profile')
                    )
                    ->enableTwoFactorAuthentication()
                    ->enableBrowserSessions(),
                FilamentModalNotificationsPlugin::make(),
//                AccountingPlugin::make(),
            ])
            ->topNavigation()
            ->resourceCreatePageRedirect('index')
            ->databaseTransactions()
            ->unsavedChangesAlerts();
    }
}
