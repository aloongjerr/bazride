<?php

namespace App\Providers\Filament;

use AloongJerr\Accounting\AccountingPlugin;
use App\Enums\LocaleEnum;
use App\Facades\Bazride;
use App\Models\Role;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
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
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jeffgreco13\FilamentBreezy\BreezyCore;
use Waguilar\FilamentGuardian\FilamentGuardianPlugin;
use Wezlo\FilamentModalNotifications\FilamentModalNotificationsPlugin;

class NakhodaPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('nakhoda')
            ->domain(Bazride::generateSubDomain('nakhoda'))
            ->path('')
            ->viteTheme('resources/css/filament/nakhoda/theme.css')
            ->font('Poppins')
            ->brandLogo(Storage::disk('assets')->url('logo/logo-light.png'))
            ->darkModeBrandLogo(Storage::disk('assets')->url('logo/logo-dark.png'))
            ->brandLogoHeight('2rem')
            ->authGuard('web')
            ->login()
            ->passwordReset()
            ->emailVerification()
            ->emailChangeVerification()
            ->colors([
                'danger' => Color::Rose,
                'gray' => Color::Gray,
                'info' => Color::Sky,
                'primary' => Color::Indigo,
                'success' => Color::Green,
                'warning' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\\Filament\\Clusters')
            ->pages([
                Dashboard::class,
            ])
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
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugins([
                FilamentLanguageSwitcherPlugin::make()
                    ->locales(function (): array {
                        return collect(LocaleEnum::cases())->map(fn(LocaleEnum $locale) => [
                            'code' => $locale->value,
                            'name' => $locale->getLabel(),
                            'flag' => $locale->getFlagCode()
                        ])->toArray();
                    })
                    ->showOnAuthPages(),
//                FilamentShieldPlugin::make()
//                    ->navigationSort(92)
//                    ->globallySearchable(false)
//                    ->gridColumns([
//                        'default' => 1,
//                        'sm' => 2,
//                        'lg' => 3
//                    ])
//                    ->sectionColumnSpan(1)
//                    ->checkboxListColumns([
//                        'default' => 1,
//                        'sm' => 2,
//                        'lg' => 4,
//                    ])
//                    ->resourceCheckboxListColumns([
//                        'default' => 1,
//                        'sm' => 2,
//                    ]),
                FilamentGuardianPlugin::make()
                    ->navigationIcon('heroicon-o-shield-check')
                    ->activeNavigationIcon('heroicon-s-shield-check')
                    ->navigationGroup(__('filament-shield::filament-shield.nav.group'))
                    ->navigationSort(92)
                    ->customTabIcon('eos-dashboard-customize')
                    ->permissionCheckboxColumns([
                        'md' => 2,
                        'lg' => 4
                    ])
                    ->collapseResourceSections()
                    ->registerNavigation(),
                BreezyCore::make()
                    ->myProfile(
                        hasAvatars: true, // Enables the avatar upload form component (default = false)
                        slug: 'profile' // Sets the slug for the profile page (default = 'my-profile')
                    )
                    ->enableTwoFactorAuthentication()
                    ->enableBrowserSessions(),
                FilamentModalNotificationsPlugin::make(),
//                AccountingPlugin::make()
            ])
            ->unsavedChangesAlerts();
    }
}
