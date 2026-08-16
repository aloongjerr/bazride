<?php

namespace App\Providers\Filament;

use App\Facades\Bazride;
use App\Filament\Guardian\Pages\Auth\GuardianRegister;
use App\Filament\Provider\Pages\Auth\ProviderRegister;
use App\Http\Middleware\Guardian\PendingGuardianInformation;
use Caresome\FilamentAuthDesigner\AuthDesignerPlugin;
use Caresome\FilamentAuthDesigner\Data\AuthPageConfig;
use Caresome\FilamentAuthDesigner\Enums\MediaPosition;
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
use Wezlo\FilamentModalNotifications\FilamentModalNotificationsPlugin;

class GuardianPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('guardian')
            ->domain(Bazride::generateSubDomain('guardian'))
            ->path('')
            ->viteTheme('resources/css/filament/guardian/theme.css')
            ->font('Poppins')
            ->brandLogo(storage_assets()->url('logo/logo-light.png'))
            ->darkModeBrandLogo(storage_assets()->url('logo/logo-dark.png'))
            ->brandLogoHeight('2rem')
            ->authGuard('web')
            ->login()
            ->registration(GuardianRegister::class)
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
            ->discoverResources(in: app_path('Filament/Guardian/Resources'), for: 'App\Filament\Guardian\Resources')
            ->discoverPages(in: app_path('Filament/Guardian/Pages'), for: 'App\Filament\Guardian\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Guardian/Widgets'), for: 'App\Filament\Guardian\Widgets')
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
                PendingGuardianInformation::class
            ])
            ->plugins([
                FilamentLanguageSwitcherPlugin::make()
                    ->locales([
                        ['code' => 'en', 'name' => 'English', 'flag' => 'gb'],
                        ['code' => 'ms', 'name' => 'Bahasa Malaysia', 'flag' => 'my'],
                    ])
                    ->showOnAuthPages(),
                AuthDesignerPlugin::make()
//                    TODO: Should fetch media from setting.
                    ->defaults(fn(AuthPageConfig $config) => $config
                        ->media(storage_public()->url('temp/provider-login.jpg'), 'BazRide.com')
                        ->mediaPosition(MediaPosition::Cover)
                        ->blur(6)
                    )
                    ->login()
                    ->registration(fn(AuthPageConfig $config) => $config
                        ->usingPage(GuardianRegister::class))
                    ->passwordReset()
                    ->emailVerification()
                    ->themeToggle(),
                BreezyCore::make()
                    ->myProfile(
                        hasAvatars: true, // Enables the avatar upload form component (default = false)
                        slug: 'profile' // Sets the slug for the profile page (default = 'my-profile')
                    )
                    ->enableTwoFactorAuthentication()
                    ->enableBrowserSessions(),
                FilamentModalNotificationsPlugin::make(),
            ])
            ->topNavigation()
            ->databaseTransactions()
            ->unsavedChangesAlerts();
    }
}
