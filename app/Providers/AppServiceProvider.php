<?php

namespace App\Providers;

use AbdulmajeedJamaan\FilamentTranslatableTabs\TranslatableTabs;
use App\Enums\LocaleEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Livewire\Notifications;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Tapp\FilamentProgressBarColumn\Tables\Columns\ProgressBarColumn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * ProviderRegister any application services.
     */
    public function register(): void
    {
        $this->registerConfigurations();
        $this->registerRenderHooks();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->bootTranslatableTabs();
    }

    protected function bootTranslatableTabs(): void
    {
        TranslatableTabs::configureUsing(function (TranslatableTabs $component) {
            $component->locales(fn() => array_column(LocaleEnum::cases(), 'value'))
                ->localesLabels(fn() => collect(LocaleEnum::cases())->mapWithKeys(fn(LocaleEnum $locale) => [$locale->value => $locale->getLabel()]));
        });
    }

    protected function registerRenderHooks(): void
    {
        $this->renderHookFavicon();
    }

    private function renderHookFavicon(): void
    {
        $storage = Storage::disk('assets');

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn(): View => view('extra.favicons', ['storage' => $storage])
        );
    }

    protected function registerConfigurations(): void
    {
        $this->registerFilesystemDisks();
        $this->registerDefaultFilamentComponents();

    }

    private function registerDefaultFilamentComponents(): void
    {
        TextInput::configureUsing(function (TextInput $component) {
            $component->trim();
        });

        EditAction::configureUsing(function (EditAction $component) {
            $component->color('info');
        });

        ProgressBarColumn::configureUsing(function(ProgressBarColumn $component) {
            $component
                ->dangerColor(Color::Rose[600])
                ->warningColor(Color::Amber[600])
                ->successColor(Color::Green[600]);
        });

        Notifications::alignment(Alignment::End);
        Notifications::verticalAlignment(VerticalAlignment::End);

    }

    private function registerFilesystemDisks(): void
    {
        $bootableDisks = config('filesystems.bootable_disks');
        $appUrl = config('app.url');
        foreach ($bootableDisks as $disk) {
            $diskConfig = config('filesystems.disks.' . $disk);
            $diskUrl = str($diskConfig['url'])->replace($appUrl, request()->schemeAndHttpHost());
            Config::set('filesystems.disks.' . $disk . '.url', $diskUrl->value());
        }
    }
}
