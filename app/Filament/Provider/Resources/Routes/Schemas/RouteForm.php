<?php

namespace App\Filament\Provider\Resources\Routes\Schemas;

use App\Enums\LocationTypeEnum;
use App\Enums\RouteTripSegmentEnum;
use App\Filament\Provider\Resources\Routes\Pages\CreateRoute;
use App\Filament\Schemas\Components\PostcodeFieldSet;
use App\Models\Location;
use App\Models\RouteTrip;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Closure;
use Filament\Facades\Filament;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Http\Request;

class RouteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    static::getRouteStep(),
                    static::getRouteTripStep()

                ])
                    ->startOnStep(fn(Request $request) => $request->input('step') ?? 1)
                    ->persistStepInQueryString()
                    ->columnSpanFull()
            ]);
    }

    public static function getRouteStep(): Step
    {
        /** @var User $user */
        $user = Filament::auth()->user();

        return Step::make('models.routes.label')
            ->translateLabel()
            ->schema([
                static::getNameField(),
                static::getVehicleField(),
                Hidden::make('provider_id')
                    ->default($user->provider->getKey()),
                Hidden::make('user_id')
                    ->default($user->getKey()),
            ])
            ->columns(2);
    }

    public static function getNameField(): TextInput
    {
        return TextInput::make('name')
            ->label('models.routes.name')
            ->translateLabel()
            ->required();
    }

    public static function getVehicleField(): Select
    {
        return Select::make('vehicle_id')
            ->relationship('vehicle', 'plate_no')
            ->getOptionLabelFromRecordUsing(fn(Vehicle $vehicle) => "{$vehicle->type->getLabel()} - {$vehicle->plate_no}")
            ->required();
    }

    public static function getCreateRouteTripStep(): Step
    {
        return Step::make('models.route_trips.label')
            ->translateLabel()
            ->schema([
                Tabs::make()
                    ->tabs([
                        static::getTabRouteTripToSchool(),
                        static::getTabRouteTripFromSchool()
                    ])
            ]);
    }

    public static function getTabRouteTripToSchool(): Tabs\Tab
    {
        return Tabs\Tab::make(RouteTripSegmentEnum::TO_SCHOOL->getLabel())
            ->id(RouteTripSegmentEnum::TO_SCHOOL->value)
            ->schema([
                static::getRouteTripStopRepeater(RouteTripSegmentEnum::TO_SCHOOL)
                    ->schema([
                        static::getRouteTripStopLocationField(),
                        static::getRouteTripStopEtaField(),
                    ]),
            ]);
//            ->live()
//            ->afterStateUpdated(function (Set $set, $state) {
//                $from_school_fields = collect($state['trip_to_school'])
//                    ->reverse()
//                    ->map(function ($item) {
//                        return [
//                            ...$item,
//                            'eta' => null
//                        ];
//                    })
//                    ->all();
//                $set('trip_from_school', $from_school_fields);
//            });
    }

    public static function getTabRouteTripFromSchool(): Tabs\Tab
    {
        return Tabs\Tab::make(RouteTripSegmentEnum::FROM_SCHOOL->getLabel())
            ->id(RouteTripSegmentEnum::FROM_SCHOOL->value)
            ->schema([
                static::getRouteTripStopRepeater(RouteTripSegmentEnum::FROM_SCHOOL)
                    ->schema([
                        static::getRouteTripStopLocationField(),
                        static::getRouteTripStopEtaField(),
                    ]),
            ]);
    }

    public static function getRouteTripStopEtaField(): TimePicker
    {
        return TimePicker::make('eta')
            ->format('h:i A')
            ->seconds(false)
            ->required();
    }

    public static function getRouteTripStopLocationField(): Select
    {
        return Select::make('location_id')
            ->options(Location::query()->limit(20)->get()->pluck('option_label', 'id')->all())
            ->searchable()
            ->getSearchResultsUsing(fn(string $search): array => Location::query()
                ->where('name', 'LIKE', "%{$search}%")
                ->limit(20)
                ->get()
                ->pluck('option_label', 'id')
                ->all()
            )
            ->createOptionForm([
                Select::make('type')
                    ->options(LocationTypeEnum::class)
                    ->required(),
                TextInput::make('name')
                    ->required(),
                PostcodeFieldSet::make()
                    ->markAsRequired(),
                Hidden::make('provider_id')->default(function () {
                    /** @var User $user */
                    $user = Filament::auth()->user();
                    return $user->provider->getKey();
                })
            ])
            ->createOptionUsing(function (array $data) {
                return Location::query()->create($data)->getKey();
            })
            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
            ->allowHtml()
            ->required();
    }

    public static function getRouteTripStopRepeater(RouteTripSegmentEnum $trip_segment): Repeater
    {
        return Repeater::make("trip_{$trip_segment->value}")
            ->compact()
            ->table([
                Repeater\TableColumn::make('Location')
                    ->markAsRequired(),
                Repeater\TableColumn::make('Estimated Time of Arrival')
                    ->markAsRequired()
            ])
            ->reorderable()
            ->markAsRequired();
    }

    public static function getRouteTripStep(): Step
    {
        return Step::make('models.route_trips.label')
            ->translateLabel()
            ->schema([
                static::getRouteTripField()
            ])
            ->columns(2);
    }

    public static function getRouteTripField(): Repeater
    {
        return Repeater::make('route_trips')
            ->label('models.route_trips.label')
            ->translateLabel()
            ->relationship()
            ->schema([
                Select::make('segment')
                    ->options(RouteTripSegmentEnum::class)
                    ->disabled()
                    ->saved(),
                TimePicker::make('start_time')
                    ->format('h:i A')
                    ->seconds(false)
                    ->required(),
                Repeater::make('route_stops')
                    ->relationship()
                    ->schema([
                        Select::make('location_id')
                            ->relationship('location', 'name')
                            ->getOptionLabelFromRecordUsing(fn(Location $location) => "<div>{$location->name}</div><span class='text-gray-600 dark:text-gray-400'>{$location->city}, {$location->state->getLabel()}</span>")
                            ->createOptionForm([
                                Select::make('type')
                                    ->options(LocationTypeEnum::class)
                                    ->required(),
                                TextInput::make('name')
                                    ->required(),
                                PostcodeFieldSet::make()
                                    ->markAsRequired(),
                                Hidden::make('provider_id')->default(function () {
                                    /** @var User $user */
                                    $user = Filament::auth()->user();
                                    return $user->provider->getKey();
                                })
                            ])->createOptionUsing(function (array $data) {
                                return Location::query()->create($data)->getKey();
                            })
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->live()
                            ->allowHtml()
                            ->searchable()
                            ->preload()
                            ->optionsLimit(20)
                            ->required(),
                        TimePicker::make('eta')
                            ->format('h:i A')
                            ->seconds(false)
                            ->required()
                    ])
                    ->mutateRelationshipDataBeforeCreateUsing(function (array $data) {
                        dd($data, "Create");
                    })
                    ->mutateRelationshipDataBeforeSaveUsing(function (array $data) {
                        dd($data, "Save");
                    })
                    ->orderColumn('stop_order')
                    ->collapsible()
                    ->reorderable()
                    ->reorderableWithButtons()
                    ->reorderableWithDragAndDrop(false)
                    ->itemLabel(fn(array $state) => $state['location_id'] ? Location::query()->find($state['location_id'])->name : null)
                    ->required(),
            ])
            ->addable(false)
            ->deletable(false)
            ->reorderable(false)
            ->itemLabel(fn(array $state): ?string => $state['segment']?->getLabel() ?? null)
            ->grid(2)
            ->required()
            ->columnSpanFull();
    }
}
