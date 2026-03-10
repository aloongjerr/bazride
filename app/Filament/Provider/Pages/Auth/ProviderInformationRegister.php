<?php

namespace App\Filament\Provider\Pages\Auth;

use App\Enums\LegalDocumentEnum;
use App\Enums\MalaysiaStateEnum;
use App\Enums\ProviderTypeEnum;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns;
use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\RenderHook;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\HtmlString;
use LogicException;

class ProviderInformationRegister extends Page implements HasSchemas
{
    use Concerns\CanUseDatabaseTransactions, InteractsWithSchemas;

    protected string $view = 'filament.provider.pages.auth.provider-information-register';
    protected static string $layout = 'filament-panels::components.layout.simple';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $slug = 'onboarding/pending-provider-information';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function getUser(): Authenticatable|Model
    {
        $user = Filament::auth()->user();

        if (!$user instanceof Model) {
            throw new LogicException('The authenticated user object must be an Eloquent model to allow the provider page to update it.');
        }

        return $user;
    }

    public function getTitle(): string|Htmlable
    {
        return __('pages.provider_information_register.title');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('pages.provider_information_register.subheading');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Text::make(new HtmlString(__('pages.provider_information_register.form_note')))
                    ->columnSpanFull(),
//                ...$this->getProviderTypeFormComponent(),
                $this->getBusinessNameFormComponent(),
                $this->getBusinessSsmFormComponent(),
                ...$this->getBusinessAddressFormComponent(),
                $this->getPhoneFormComponent(),
                $this->getFaxFormComponent(),
                $this->getWebsiteFormComponent(),
                $this->getTncAcceptanceComponent()
            ])
            ->columns(2)
            ->statePath('data');
    }

    protected function getProviderTypeFormComponent(): array
    {
        return [
            Select::make('type')
                ->label('models.providers.type')
                ->default(ProviderTypeEnum::INDIVIDUAL)
                ->translateLabel()
                ->options(ProviderTypeEnum::class)
                ->live()
                ->required()
                ->columnSpanFull(),
            Text::make(function (Get $get) {
                /** @var ProviderTypeEnum $type */
                $type = $get('type');
                return $type?->getDescription();
            })
                ->color('info')
                ->columnSpanFull()
                ->visible(fn(Get $get) => $get('type') !== null)
        ];
    }

    protected function getBusinessNameFormComponent(): Component
    {
        return TextInput::make('business_name')
            ->label('models.providers.business_name')
            ->placeholder('ABC Transport / Abu Bin Abdullah')
            ->translateLabel()
            ->required();
    }

    protected function getBusinessSsmFormComponent(): Component
    {
        return TextInput::make('ssm')
            ->label('models.providers.ssm')
            ->translateLabel()
            ->placeholder('1234567-X')
            ->required(fn(Get $get) => $get('type') !== null && $get('type') === ProviderTypeEnum::ORGANISATION);
    }

    protected function getBusinessAddressFormComponent(): array
    {
        return [
            FusedGroup::make([
                Textarea::make('address')
                    ->label('models.providers.address')
                    ->translateLabel()
                    ->placeholder(fn() => __('pages.provider_information_register.form.address_placeholder'))
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('postcode')
                    ->label('models.providers.postcode')
                    ->translateLabel()
                    ->placeholder(__('models.providers.postcode'))
                    ->numeric()
                    ->length(5)
                    ->live(true)
                    ->afterStateUpdated(function (Set $set, ?string $state) {
                        $response = collect(Http::get(route('bazride.api.postcode', ['postcode' => $state]))->json());

                        if ($response->count() > 0) {
                            $set('city', $response->get('city'));
                            $set('state', $response->get('state'));
                        } else {
                            $set('city', '');
                            $set('state', '');
                        }
                    })
                    ->required(),
                TextInput::make('city')
                    ->label('models.providers.city')
                    ->translateLabel()
                    ->placeholder(__('models.providers.city'))
                    ->required(),
                Select::make('state')
                    ->label('models.providers.state')
                    ->translateLabel()
                    ->options(MalaysiaStateEnum::class)
                    ->placeholder(__('models.providers.state'))
                    ->required()
                    ->columnSpanFull(),
            ])
                ->columns(2)
                ->label('models.providers.address')
                ->translateLabel()
                ->columnSpanFull()

        ];
    }

    public function getPhoneFormComponent()
    {
        return TextInput::make('phone')
            ->label('models.providers.phone')
            ->translateLabel()
            ->default('+60')
            ->required();
    }

    public function getFaxFormComponent()
    {
        return TextInput::make('fax')
            ->label('models.providers.fax')
            ->translateLabel()
            ->default('+60');
    }

    public function getWebsiteFormComponent()
    {
        return TextInput::make('website')
            ->label('models.providers.website')
            ->translateLabel()
            ->placeholder('https://mywebsite.com');
    }

    public function getTncAcceptanceComponent()
    {
        return Text::make(fn() => new HtmlString(__('pages.provider_information_register.form.tnc_acceptance', [
            'terms_providers_link' => LegalDocumentEnum::TERMS_FOR_PROVIDER->getUrl(),
            'terms_providers_title' => LegalDocumentEnum::TERMS_FOR_PROVIDER->getLabel()
        ])))
            ->columnSpanFull();
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent()
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->fullWidth()
                    ->key('form-actions'),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('general.continue')
                ->translateLabel()
                ->submit('save')
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $provider = $this->wrapInDatabaseTransaction(function () use ($data): Model {
            $data['type'] = ProviderTypeEnum::INDIVIDUAL;
            $data['fax'] = $data['fax'] === '+60' ? null : $data['fax'];
            $data['tnc_accepted'] = true;

            /** @var User $user */
            $user = filament()->auth()->user();

            return $user->provider()->create($data);
        });

        Notification::make('saved_provider_information')
            ->title(fn() => __('pages.provider_information_register.notification.title'))
            ->body(fn() => __('pages.provider_information_register.notification.body'))
            ->icon(Heroicon::DocumentCheck)
            ->success()
            ->send();

        $this->redirect(Dashboard::getUrl(panel: filament()->getCurrentPanel()->getId()));

    }

    public static function canAccess(): bool
    {

        return Filament::auth()->user() !== null;
    }

    public function getMaxContentWidth(): Width
    {
        return Width::ExtraLarge;
    }

    public function getExtraBodyAttributes(): array
    {
        return [
            'class' => 'provider-information-register-page',
        ];
    }
}
