<?php

namespace App\Filament\Guardian\Resources\Providers\Pages;

use App\Enums\RouteSubscriptionTypeEnum;
use App\Filament\Guardian\Resources\Providers\ProviderResource;
use App\Models\Destination;
use App\Services\FuzzySearchService;
use App\Traits\HasIconHeading;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\RenderHook;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\Attributes\Url;

/**
 * @property Schema $providerSearchForm
 */
class ListProviders extends ListRecords
{
    use HasIconHeading;

    #[Url(as: 'via')]
    public ?string $via = 'school';
    public ?array $providerSearchFormData = [];
    protected static string $resource = ProviderResource::class;

    public function mount(): void
    {
        parent::mount();
        $this->providerSearchForm->fill();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTitle(): Htmlable|string
    {
        return __('models.providers.label_navigation.guardian');
    }


    public function providerSearchForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()
                    ->tabs([
                        Tabs\Tab::make('School')
                            ->key('school')
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->schema([
                                        Select::make('school_id')
                                            ->label('I\'m looking for a school transport provider')
                                            ->prefix('for')
                                            ->placeholder('Select school')
                                            ->searchable()
                                            ->allowHtml()
                                            ->getSearchResultsUsing(function (?string $search) {
                                                $result = FuzzySearchService::searchDestination($search);
                                                return $result->pluck('option_label', 'id')->all();
                                            })
                                            ->getOptionLabelUsing(fn($value) => Destination::query()->find($value)?->option_label)
                                            ->validationAttribute('School')
                                            ->required(),
                                        FusedGroup::make([
                                            TextInput::make('required_capacity')
                                                ->prefix('for')
                                                ->suffix('passenger')
                                                ->numeric()
                                                ->live()
                                                ->afterStateUpdated(fn(TextInput $component, int $state) => $component->suffix($state > 1 ? 'passengers' : 'passenger'))
                                                ->step(1)
                                                ->minValue(1)
                                                ->default(1)
                                                ->required(),
                                            Select::make('trip_type')
                                                ->options(collect(
                                                    array_column(RouteSubscriptionTypeEnum::cases(), 'value', 'value'))
                                                    ->map(fn($value) => __("enums.RouteSubscriptionTypeEnum.route_finder.{$value}"))
                                                    ->all()
                                                )
                                                ->getOptionLabelUsing(fn($value) => __("enums.RouteSubscriptionTypeEnum.route_finder.{$value}"))
                                                ->default(RouteSubscriptionTypeEnum::ROUND_TRIP)
                                                ->native(false)
                                        ])->columns(['sm' => 2]),

                                    ])
                                    ->footerActions([
                                        $this->getSearchFormAction()
                                    ])
                            ]),
                        Tabs\Tab::make(__('models.vehicles.form.plate_no'))
                            ->key('plate_no')
                            ->schema([
                                TextInput::make('plate_no')
                                    ->hiddenLabel()
                                    ->placeholder(__('models.vehicles.form.plate_number_placeholder'))
                                    ->suffixAction($this->getSearchFormAction())
                            ])
                    ])
                    ->persistTabInQueryString('via'),
            ])
            ->statePath('providerSearchFormData');
    }

    public function getFormContentComponent(): Component
    {

        return Form::make([EmbeddedSchema::make('providerSearchForm')])
            ->id('providerSearchForm')
            ->livewireSubmitHandler('search')
            ->footer([
            ]);
    }

    protected function getSearchActions(): array
    {

        return [
            $this->getSearchFormAction(),
        ];
    }

    protected function getSearchFormAction(): Action
    {
        return Action::make('search')
            ->label(__('components.actions.search'))
            ->icon('tabler-search')
            ->submit('search')
            ->action('search');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getTabsContentComponent(),
                $this->getFormContentComponent(),
                RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_BEFORE),
                EmbeddedTable::make(),
                RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_AFTER),
            ]);
    }

    public function search(): void
    {
        $d = $this->providerSearchForm->validate();
        dd($d);
        $data = $this->providerSearchForm->getState();

        $result = match ($this->via) {
            'plate_no' => $this->searchViaPlateNo($data['plate_no']),
            default => $this->searchViaRoute($data['location_search'], $data['destination_search']),
        };
    }

    public function searchViaPlateNo($search)
    {
        $service = new FuzzySearchService();
        $result = $service->searchVehicle($search);
        return $result->load(['provider.user']);
    }

    public function searchViaRoute($location, $destination)
    {
        $service = new FuzzySearchService();

        $locations = $service->searchLocation($location);
        $destinations = $service->searchDestination($destination);

        dd($locations, $destinations);

    }
}
