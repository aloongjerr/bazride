<?php

namespace App\Filament\Provider\Resources\RouteSchedules\Pages;

use AllowDynamicProperties;
use App\Data\RouteScheduleStop\RouteScheduleStopData;
use App\Enums\RouteScheduleSegmentEnum;
use App\Enums\RouteScheduleStatusEnum;
use App\Filament\Provider\Resources\RouteSchedules\RouteScheduleResource;
use App\Models\Destination;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteSchedule;
use App\Models\RouteScheduleRoute;
use App\Models\RouteScheduleSegment;
use App\Models\RouteScheduleStop;
use App\Models\RouteSegmentCapacitySnapshot;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\CanUseDatabaseTransactions;
use Filament\Pages\Concerns\HasUnsavedDataChangesAlert;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Facades\FilamentView;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Js;
use Livewire\Attributes\On;
use Throwable;

/**
 * @property RouteSchedule | Model | int | string | null $record
 * @property Schema form
 * @method RouteSchedule getRecord()
 */
#[AllowDynamicProperties]
class ManageRouteScheduleStops extends Page
{
    use CanUseDatabaseTransactions, InteractsWithRecord, HasUnsavedDataChangesAlert;

    protected static string $resource = RouteScheduleResource::class;
    public ?array $data = [];
    public ?string $previousUrl = null;
    protected array $extraBodyAttributes = [
        'class' => 'manage-route-schedule-page'
    ];

    public array $selectedRoutes = [];
    public array $originalSelectedRoutes = [];
    public array $addedRoutes = [];
    public array $removeRoutes = [];
    public bool $routesChanged = false;
    public array $stopPools = [];

    public array $segments = [
        RouteScheduleSegmentEnum::TO_SCHOOL->value => [],
        RouteScheduleSegmentEnum::FROM_SCHOOL->value => [],
    ];

    #[On('refresh-page')]
    public function refresh(): void {

    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record)->load(['routes', 'routeScheduleSegments']);

        $this->loadExistingState($this->record);

        $this->form->fill($this->fillData());
    }

    protected function fillData(): array
    {
        return [
            'id' => $this->record->getKey(),
            'name' => $this->record->name,
            'vehicle_id' => $this->record->vehicle_id,
            'session' => $this->record->session,
            'routes' => $this->selectedRoutes,
            'segments' => $this->segments,
        ];
    }

    protected function loadExistingState(RouteSchedule $record): void
    {
        $this->selectedRoutes = $record->routes->select(['route_id'])->toArray();

        $this->originalSelectedRoutes = $this->selectedRoutes;

        $this->generateStopPools();

        $this->segments = $this->loadSegments($record);
    }

    protected function loadSegments(RouteSchedule $record): array
    {
        $segments = [];

        $dbSegments = $record
            ->routeScheduleSegments()
            ->with('routeScheduleStops')
            ->get();

        /**
         * @var RouteScheduleSegment $segment
         */
        foreach ($dbSegments as $segment) {
            $stops = $segment
                ->routeScheduleStops()
                ->orderBy('sequence')
                ->get()
                ->map(function (RouteScheduleStop $stop) {
                    return [
                        'pointable' => $stop->pointable->toArray(),
                        'pointable_type' => $stop->pointable_type,
                        'pointable_id' => $stop->pointable_id,
                        'scheduled_time' => $stop->scheduled_time,
                    ];
                })->toArray();

            $segments[$segment->segment->value] = $stops;
        }

        if (!isset($segments[RouteScheduleSegmentEnum::TO_SCHOOL->value])) {
            $segments[RouteScheduleSegmentEnum::TO_SCHOOL->value] = [];
        }

        if (!isset($segments[RouteScheduleSegmentEnum::FROM_SCHOOL->value])) {
            $segments[RouteScheduleSegmentEnum::FROM_SCHOOL->value] = [];
        }

        return $segments;
    }

    public function defaultForm(Schema $schema): Schema
    {
        if (!$schema->hasCustomColumns()) {
            $schema->columns($this->hasInlineLabels() ? 1 : 2);
        }

        return $schema
            ->inlineLabel($this->hasInlineLabels())
            ->model($this->getRecord())
            ->operation('manage')
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        /**
         * @var RouteScheduleResource $resource
         */
        $resource = static::getResource();

        return $schema
            ->components([
                ...$resource::form($schema)->getComponents(),
                Wizard::make([
                    Wizard\Step::make('Route Selection')
                        ->schema([
                            Repeater::make('routes')
                                ->table([
                                    Repeater\TableColumn::make(__('models.routes.label'))
                                ])
                                ->schema([
                                    Select::make('route_id')
                                        ->options(fn() => Route::query()
                                            ->ownedByProvider($this->getRecord()->provider_id)
                                            ->orderBy('name')
                                            ->pluck('name', 'id')
                                            ->toArray()
                                        )
                                        ->searchable()
                                        ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                        ->required()
                                ])
                                ->reorderable(false)
                                ->required()
                                ->live(true)
                                ->afterStateUpdated(function (array $state) {
                                    $data = collect($state)->filter(fn($item) => !is_null($item['route_id']));

                                    $this->selectedRoutes = $data->all();
                                    $this->detectRouteChanges();
                                    if ($this->routesChanged) {
                                        $this->generateStopPools();
                                    }
                                })
                        ])
                        ->afterValidation(function (Set $set, $state) {
                            if ($this->routesChanged) {
                                $this->syncRouteSegments();
                                $set('segments.' . RouteScheduleSegmentEnum::TO_SCHOOL->value, $this->segments[RouteScheduleSegmentEnum::TO_SCHOOL->value]);
                                $this->form->fill($this->form->getRawState());
                            }
                        }),
                    Wizard\Step::make('Trip to School')
                        ->schema([
                            Repeater::make('segments.' . RouteScheduleSegmentEnum::TO_SCHOOL->value)
                                ->table([
                                    Repeater\TableColumn::make('Pickup / Drop Point'),
                                    Repeater\TableColumn::make('Scheduled Time'),
                                ])
                                ->schema([
                                    Text::make(fn($state) => new HtmlString($state['pointable']['option_label'] ?? '')),
                                    TimePicker::make('scheduled_time')
                                        ->format('h:i A')
                                        ->seconds(false)
                                        ->required()
                                ])
                                ->columns(2)
                                ->addable(false)
                                ->deletable(false)
                                ->reorderableWithDragAndDrop(false)
                                ->reorderableWithButtons()
                                ->live(true)
                                ->afterStateUpdated(function (array $state) {
                                    $this->segments[RouteScheduleSegmentEnum::TO_SCHOOL->value] = $state;
                                })
                        ])
                        ->afterValidation(function (Get $get, Set $set) {
                            $newFromSchool = $this->syncFromSchoolRoutesSegment(
                                $get('segments.' . RouteScheduleSegmentEnum::TO_SCHOOL->value),
                                $get('segments.' . RouteScheduleSegmentEnum::FROM_SCHOOL->value)
                            );
                            $set('segments.' . RouteScheduleSegmentEnum::FROM_SCHOOL->value, $newFromSchool);
                            $this->form->fill($this->form->getRawState());
                        }),
                    Wizard\Step::make('Trip from School')
                        ->schema([
                            Repeater::make('segments.' . RouteScheduleSegmentEnum::FROM_SCHOOL->value)
                                ->table([
                                    Repeater\TableColumn::make('Pickup / Drop Point'),
                                    Repeater\TableColumn::make('Scheduled Time'),
                                ])
                                ->schema([
                                    Text::make(fn($state) => new HtmlString($state['pointable']['option_label'])),
                                    TimePicker::make('scheduled_time')
                                        ->format('h:i A')
                                        ->seconds(false)
                                        ->required()
                                ])
                                ->columns(2)
                                ->addable(false)
                                ->deletable(false)
                                ->reorderableWithDragAndDrop(false)
                                ->reorderableWithButtons()
                                ->live(true)
                                ->afterStateUpdated(function (array $state) {
                                    $this->segments[RouteScheduleSegmentEnum::FROM_SCHOOL->value] = $state;
                                })
                        ])
                        ->afterValidation(function (Get $get, Set $set, $state) {
                            $set('review_to_school', $state['segments'][RouteScheduleSegmentEnum::TO_SCHOOL->value]);
                            $set('review_from_school', $state['segments'][RouteScheduleSegmentEnum::FROM_SCHOOL->value]);
                            $this->form->fill($this->form->getRawState());
                        }),
                    Wizard\Step::make('Review')
                        ->schema([
                            Repeater::make('review_to_school')
                                ->table([
                                    Repeater\TableColumn::make('Pickup / Drop Location'),
                                    Repeater\TableColumn::make('Type'),
                                    Repeater\TableColumn::make('Scheduled Time')
                                ])
                                ->schema([
                                    Text::make(fn($state) => new HtmlString($state['pointable']['option_label'])),
                                    Text::make(fn($state) => $state['pointable_type'] === Location::class ? 'Pickup' : 'Drop Off')
                                        ->extraAttributes(['style' => 'display: block; text-align: center;']),
                                    Text::make(fn($state) => Carbon::createFromFormat('H:i', $state['scheduled_time'])
                                        ->format('h:i A'))
                                        ->extraAttributes(['style' => 'display: block; text-align: center;']),
                                ])
                                ->disabled(),
                            Repeater::make('review_from_school')
                                ->table([
                                    Repeater\TableColumn::make('Pickup / Drop Location'),
                                    Repeater\TableColumn::make('Type'),
                                    Repeater\TableColumn::make('Scheduled Time')
                                ])
                                ->schema([
                                    Text::make(fn($state) => new HtmlString($state['pointable']['option_label'])),
                                    Text::make(fn($state) => $state['pointable_type'] === Destination::class ? 'Pickup' : 'Drop Off')
                                        ->extraAttributes(['style' => 'display: block; text-align: center;']),
                                    Text::make(fn($state) => Carbon::createFromFormat('H:i', $state['scheduled_time'])
                                        ->format('h:i A'))
                                        ->extraAttributes(['style' => 'display: block; text-align: center;'])
                                ])
                                ->disabled(),
                        ]),
                ])
                    ->columnSpanFull()
                    ->submitAction($this->getSaveFormAction())
            ]);
    }

    public function syncFromSchoolRoutesSegment(array $to_school, $from_school): array
    {
        $toSchoolReversed = collect($to_school)->reverse()->values();

        $existingFromSchool = collect($from_school)
            ->keyBy(fn($item) => $item['pointable_type'] . '_' . $item['pointable_id']);

        $newFromSchool = $toSchoolReversed->map(function ($item) use ($existingFromSchool) {
            $uniqueKey = $item['pointable_type'] . '_' . $item['pointable_id'];

            if ($existingFromSchool->has($uniqueKey)) {
                return $existingFromSchool->get($uniqueKey);
            }

            $newItem = $item;
            $newItem['scheduled_time'] = null;
            return $newItem;
        });

        $this->segments[RouteScheduleSegmentEnum::FROM_SCHOOL->value] = $newFromSchool->all();

        return $newFromSchool->all();
    }

    public function syncRouteSegments(): void
    {
        $stops = collect($this->stopPools)
            ->map(function ($items, $type) {

                return collect($items)
                    ->map(fn($item) => [
                        'pointable' => $item,
                        'pointable_type' => $type,
                        'pointable_id' => $item['id'],
                        'scheduled_time' => null,
                    ]);
            })->flatten(1);

        $to_school_segments = [];
        $from_school_segments = [];

        foreach ($stops as $stop) {
            $unique = $stop['pointable_type'] . '_' . $stop['pointable_id'];
            $to_school = collect($this->segments[RouteScheduleSegmentEnum::TO_SCHOOL->value])
                ->keyBy(fn($item) => $item['pointable_type'] . '_' . $item['pointable_id']);
            $from_school = collect($this->segments[RouteScheduleSegmentEnum::FROM_SCHOOL->value])
                ->keyBy(fn($item) => $item['pointable_type'] . '_' . $item['pointable_id']);

            if ($to_school->has($unique)) {
                $to_school_segments[] = $to_school->get($unique);
            } else {
                $to_school_segments[] = $stop;
            }

            if ($from_school->has($unique)) {
                $from_school_segments[] = $from_school->get($unique);
            } else {
                $from_school_segments[] = $stop;
            }
        }

        $segments = [
            RouteScheduleSegmentEnum::TO_SCHOOL->value => $to_school_segments,
            RouteScheduleSegmentEnum::FROM_SCHOOL->value => $from_school_segments,
        ];

        $this->segments = $segments;
    }

    public function generateStopPools(): void
    {
        $routeIds = collect($this->selectedRoutes)->pluck('route_id')->toArray();

        $routes = Route::query()
            ->whereIn('id', $routeIds)
            ->get(['location_id', 'destination_id', 'provider_id']);

        $locations = $routes->pluck('location')->unique()->toArray();
        $destinations = $routes->pluck('destination')->unique()->toArray();

        $this->stopPools = array_merge([
            Location::class => $locations,
        ], [
            Destination::class => $destinations,
        ]);
    }

    public function detectRouteChanges(): void
    {
        $current = collect($this->selectedRoutes)
            ->pluck('route_id')
            ->map(fn($id) => (int)$id)
            ->filter()
            ->unique()
            ->values()
            ->all();
        $original = collect($this->originalSelectedRoutes)
            ->pluck('route_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $this->addedRoutes = array_values(array_diff($current, $original));
        $this->removeRoutes = array_values(array_diff($original, $current));

        $this->routesChanged =
            !empty($this->addedRoutes) ||
            !empty($this->removeRoutes);
    }

    public function save(bool $shouldRedirect = true, bool $shouldSendSavedNotification = true): void
    {
        $this->authorizeAccess();

        $data = $this->form->getState();

        $record = $this->getRecord()->load('vehicle','routeScheduleSegments');
        $vehicle = $record->vehicle;

        try {
            $this->beginDatabaseTransaction();

            $added_routes = collect($this->addedRoutes)->map(fn($id) => ['route_id' => $id]);

            if ($added_routes->isNotEmpty()) {
                $record->routes()->createMany($added_routes->toArray());
            }

            $remove_routes = collect($this->removeRoutes)->map(fn($id) => ['route_id' => $id]);

            if($remove_routes->isNotEmpty()){
                $record->routes->whereIn('route_id', $remove_routes->pluck('route_id')->all())
                    ->each(function(RouteScheduleRoute $route){
                        $route->delete();
                    });
            }

            collect(RouteScheduleSegmentEnum::cases())->each(function (RouteScheduleSegmentEnum $segment_enum) use ($data, $record, $vehicle) {

                $segment_data = $data['segments'][$segment_enum->value];

                /**
                 * @var RouteScheduleSegment $segment
                 */
                $segment = $record->routeScheduleSegments()->firstOrCreate([
                    'segment' => $segment_enum
                ])->load('routeScheduleStops');


                RouteSegmentCapacitySnapshot::query()
                    ->updateOrCreate([
                        'route_schedule_segment_id' => $segment->getKey(),
                    ],[
                        'vehicle_id' => $vehicle->getKey(),
                        'seat_capacity' => $vehicle->seat_capacity,
                    ]);

                $prepare_data = collect($segment_data)->mapWithKeys(function ($raw_data, $key) {
                    $raw_data['sequence'] = $key + 1;
                    return [ collect([$raw_data['pointable_type'],$raw_data['pointable_id']])->implode('_') => RouteScheduleStopData::prepareForCreate($raw_data)];
                });

                $prepare_data->each(function ($data) use ($segment) {
                    $segment->routeScheduleStops()->updateOrCreate([
                        'route_schedule_segment_id' => $segment->getKey(),
                        'pointable_type' => $data['pointable_type'],
                        'pointable_id' => $data['pointable_id'],
                    ], [
                        'scheduled_time' => $data['scheduled_time'],
                        'sequence' => $data['sequence'],
                    ]);
                });

                $segment->routeScheduleStops->each(function (RouteScheduleStop $stop) use ($prepare_data){
                    $unique = collect([$stop->pointable_type, $stop->pointable_id])->implode('_');
                    if(!$prepare_data->has($unique)) {
                        $stop->delete();
                    }
                });

                if($record->status !== RouteScheduleStatusEnum::ACTIVE) {
                    $record->status = RouteScheduleStatusEnum::ACTIVE;
                    $record->save();
                }
            });


        } catch (Halt $exception) {
            $exception->shouldRollbackDatabaseTransaction() ?
                $this->rollBackDatabaseTransaction() :
                $this->commitDatabaseTransaction();

            return;
        } catch (Throwable $exception) {
            $this->rollBackDatabaseTransaction();

            throw $exception;
        }

        $this->commitDatabaseTransaction();

        $this->rememberData();

        if ($shouldSendSavedNotification) {
            $this->getSavedNotification()?->send();
        }

        if ($shouldRedirect && ($redirectUrl = $this->getRedirectUrl())) {
            $this->redirect($redirectUrl, navigate: FilamentView::hasSpaMode($redirectUrl));
        }
    }

    protected function getSavedNotification(): ?Notification
    {
        $title = $this->getSavedNotificationTitle();

        if (blank($title)) {
            return null;
        }

        return Notification::make()
            ->success()
            ->title($title);
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return __('filament-panels::resources/pages/edit-record.notifications.saved.title');
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->getCancelFormAction()
        ];
    }

    public function getFormContentComponent(): Component
    {

        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                $this->getFormActionsContentComponent(),
            ]);
    }

    public function getFormActionsContentComponent(): Component
    {
        return Actions::make($this->getFormActions())
            ->alignment($this->getFormActionsAlignment())
            ->sticky($this->areFormActionsSticky())
            ->key('form-actions');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent()
            ]);
    }

    protected function getFormActions(): array
    {
        return [
//            $this->getSaveFormAction(),
//            $this->getCancelFormAction(),
        ];
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('save')
            ->label(__('components.actions.save_activate'))
            ->submit('save')
            ->action('save')
            ->keyBindings(['mod+s']);
    }

    protected function getCancelFormAction(): Action
    {
        $url = $this->previousUrl ?? $this->getResourceUrl('index');

        return Action::make('cancel')
            ->label(__('filament-panels::resources/pages/edit-record.form.actions.cancel.label'))
            ->alpineClickHandler(
                FilamentView::hasSpaMode($url)
                    ? 'document.referrer ? window.history.back() : Livewire.navigate(' . Js::from($url) . ')'
                    : 'document.referrer ? window.history.back() : (window.location.href = ' . Js::from($url) . ')',
            )
            ->color('danger');
    }

    protected function getRedirectUrl(): ?string
    {
        return $this->getResourceUrl('view', ['record' => $this->getRecord()]);
    }

    protected function authorizeAccess(): void
    {
        abort_unless(static::getResource()::canEdit($this->getRecord()), 403);
    }
}
