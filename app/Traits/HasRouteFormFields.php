<?php

namespace App\Traits;

use App\Enums\LocationTypeEnum;
use App\Enums\RouteTripSegmentEnum;
use App\Facades\Bazride;
use App\Filament\Schemas\Components\PostcodeFieldSet;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicle;
use Filament\Facades\Filament;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard\Step;

trait HasRouteFormFields
{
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
            ->label('models.routes.form.name')
            ->translateLabel()
            ->required();
    }

    public static function getVehicleField(): Select
    {
        return Select::make('vehicle_id')
            ->label('models.routes.vehicle_id')
            ->translateLabel()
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
                    ]),
                static::getRouteFeeStructureSection()
            ]);
    }

    public static function getRouteFeeStructureSection(): Section
    {
        return Section::make(fn() => __('models.routes.form.section.fee_structure'))
            ->icon('fas-file-invoice-dollar')
            ->schema([
                TextInput::make('one_way_fee_amount')
                    ->label('models.routes.one_way_fee_amount')
                    ->translateLabel()
                    ->belowContent(fn() => __('models.routes.form.below_content.one_way_fee_amount'))
                    ->placeholder('0.00')
                    ->prefix(Bazride::getCurrency())
                    ->numeric()
                    ->inputMode('decimal')
                    ->step(10)
                    ->trim()
                    ->stripCharacters(','),
                TextInput::make('round_trip_fee_amount')
                    ->label('models.routes.round_trip_fee_amount')
                    ->translateLabel()
                    ->validationAttribute(__('models.routes.round_trip_fee_amount'))
                    ->placeholder('0.00')
                    ->prefix(Bazride::getCurrency())
                    ->numeric()
                    ->inputMode('decimal')
                    ->step(10)
                    ->trim()
                    ->stripCharacters(',')
                    ->required(),
                Toggle::make('is_negotiable')
                    ->label('models.routes.form.is_negotiable')
                    ->translateLabel()
                    ->default(false)
                    ->onColor('success')
                    ->offColor('danger')
                    ->live()
                    ->columnSpanFull(),
                Textarea::make('negotiation_notes')
                    ->label('models.routes.form.negotiation_notes')
                    ->translateLabel()
                    ->placeholder(fn() => __('models.routes.form.placeholder.negotiation_notes'))
                    ->rows(3)
                    ->columnSpanFull()
                    ->visible(fn(Get $get) => $get('is_negotiable') === true)
            ])
            ->columns(2);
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

    public static function getRouteTripStopRepeater(RouteTripSegmentEnum $trip_segment): Repeater
    {
        return Repeater::make("trip_{$trip_segment->value}")
            ->label("models.route_trips.form.{$trip_segment->value}_description")
            ->translateLabel()
            ->compact()
            ->table([
                Repeater\TableColumn::make(__('models.route_trips.table.route_trips.location'))
                    ->markAsRequired(),
                Repeater\TableColumn::make(__('models.route_trips.table.route_trips.eta'))
                    ->markAsRequired()
            ])
            ->reorderable()
            ->markAsRequired();
    }

    public static function getRouteTripStopLocationField(): Select
    {
        // TODO: Can edit owned item.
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
                    ->label('models.locations.type')
                    ->translateLabel()
                    ->options(LocationTypeEnum::class)
                    ->required(),
                TextInput::make('name')
                    ->label('models.locations.name')
                    ->translateLabel()
                    ->required(),
                PostcodeFieldSet::make()
                    ->label('models.locations.label')
                    ->translateLabel()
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

    public static function getRouteTripStopEtaField(): TimePicker
    {
        return TimePicker::make('eta')
            ->format('h:i A')
            ->displayFormat('h:i A')
            ->seconds(false)
            ->validationAttribute('ETA')
            ->required();
    }
}
