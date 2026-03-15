<?php

namespace App\Filament\Provider\Resources\Routes\Schemas;

use App\Enums\RateTypeEnum;
use App\Filament\Schemas\Components\PostcodeFieldSet;
use App\Models\Destination;
use App\Models\FetchArea;
use App\Models\Provider;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Operation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Unique;

class RouteForm
{
    public static function configure(Schema $schema): Schema
    {
        /** @var User $user */
        $user = Filament::auth()->user();

        return $schema
            ->components([
                static::getDestinationFieldComponent($user),
                static::getFetchAreaFieldComponent($user),
                static::getCapacityFieldComponent(),
                static::getPickupTimeFieldComponent(),
                static::getFeeStructureFieldComponent(),
                static::getAddInstructionsFieldComponent(),
            ]);
    }

    public static function getFeeStructureFieldComponent(): Repeater
    {
        return Repeater::make('fee_structure')
            ->label('models.routes.fee_structure')
            ->translateLabel()
            ->table([
                Repeater\TableColumn::make(fn() => __('models.routes.form.trip_type'))
                ->markAsRequired(),
                Repeater\TableColumn::make(fn() => __('models.routes.form.rate'))
                ->markAsRequired(),
            ])
            ->compact()
            ->schema([
                Select::make('trip_type')
                    ->label('models.routes.form.trip_type')
                    ->translateLabel()
                    ->options(RateTypeEnum::class)
                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                    ->required(),
                TextInput::make('rate')
                    ->label('models.routes.form.rate')
                    ->translateLabel()
                    ->integer()
                    ->prefix('RM')
                    ->minValue(10)
                    ->step(10)
                    ->default(100)
                    ->required()
            ])
            ->deletable(fn(string $operation) => $operation === 'create')
            ->minItems(1)
            ->maxItems(2)
            ->reorderableWithDragAndDrop(false)
            ->reorderableWithButtons()
            ->columnSpanFull();
    }

    public static function getCapacityFieldComponent(): TextInput
    {
        return TextInput::make('capacity')
            ->label('models.routes.capacity')
            ->translateLabel()
            ->integer()
            ->prefixIcon('mdi-seat')
            ->minValue(1)
            ->default(15)
            ->required();
    }

    public static function getPickupTimeFieldComponent(): TimePicker
    {
        return TimePicker::make('pickup_time')
            ->label('models.routes.pickup_time')
            ->translateLabel()
            ->format('h:i A')
            ->seconds(false)
            ->prefixIcon('mdi-timer-marker-outline')
            ->default('07:00 AM')
            ->weekStartsOnMonday()
            ->required();
    }

    public static function getAddInstructionsFieldComponent(): Textarea
    {
        return Textarea::make('additional_instruction')
            ->label('models.routes.additional_instruction')
            ->translateLabel()
            ->rows(3)
            ->placeholder(fn() => __('models.routes.form.additional_instruction'))
            ->columnSpanFull();
    }

    public static function getDestinationFieldComponent(User $user): Select
    {
        $provider = $user->provider;
        return Select::make('destination_id')
            ->label('models.routes.destination')
            ->translateLabel()
            ->prefixIcon('mdi-school')
            ->searchable()
            ->optionsLimit(20)
            ->getOptionLabelFromRecordUsing(fn(Destination $record) => self::getOptionLabel($record))
            ->allowHtml()
            ->required()
            ->relationship('destination', 'name')
            ->createOptionForm(static::getDestinationForm($provider))
            ->createOptionUsing(function (array $data) use ($user) {
                return $user->provider->destinations()->create($data)->getKey();
            })
            ->editOptionForm(static::getDestinationForm($provider))
            ->editOptionAction(function (Action $action, ?string $state) use ($user) {
                if ($state) {
                    $destination = Destination::query()->find($state);
                    $action->hidden(fn() => $destination->provider()->isNot($user->provider));
                }
                return $action;
            })
            ->disabledOn(Operation::Edit)
            ->preload();
    }

    public static function getFetchAreaFieldComponent(User $user): Select
    {
        $provider = $user->provider;
        return Select::make('fetch_area_id')
            ->label('models.routes.fetch_area')
            ->translateLabel()
            ->prefixIcon('mdi-map-marker-radius')
            ->searchable()
            ->optionsLimit(20)
            ->getOptionLabelFromRecordUsing(fn(FetchArea $record) => self::getOptionLabel($record))
            ->allowHtml()
            ->required()
            ->relationship('fetch_area', 'name')
            ->createOptionForm(static::getFetchAreaForm($provider))
            ->createOptionUsing(function (array $data) use ($user) {
                return $user->provider->fetch_areas()->create($data)->getKey();
            })
            ->editOptionForm(static::getFetchAreaForm($provider))
            ->editOptionAction(function (Action $action, ?string $state) use ($user) {
                if ($state) {
                    $fetch_area = FetchArea::query()->find($state);
                    $action->hidden(fn() => $fetch_area->provider()->isNot($user->provider));
                }
                return $action;
            })
            ->disabledOn(Operation::Edit)
            ->preload();
    }

    /**
     * @param Destination|FetchArea $record
     * @return string
     */
    protected static function getOptionLabel(Destination|FetchArea $record): string
    {
        return "<div>$record->name</div><div class='text-gray-500 text-sm'>{$record->city}, {$record->state->getLabel()}</div>";
    }

    public static function getFetchAreaForm(Provider $provider): array
    {
        return [
            TextInput::make('name')
                ->label('models.fetch_areas.name')
                ->translateLabel()
                ->unique(column: 'name', modifyRuleUsing: fn(Unique $rule, Get $get) => $rule
                    ->where('postcode', $get('postcode'))
                )
                ->placeholder(fn() => __('models.fetch_areas.form.name_placeholder'))
                ->autocapitalize('words')
                ->required(),
            PostcodeFieldSet::make()
                ->configurePostcodeFieldsUsing(fn(TextInput $postcode_field) => $postcode_field
                    ->default($provider->postcode)->required())
                ->configureCityFieldsUsing(fn(TextInput $city_field) => $city_field
                    ->default($provider->city)->required())
                ->configureStateFieldsUsing(fn(Select $state_field) => $state_field
                    ->default($provider->state)->required()),
        ];
    }

    public static function getDestinationForm(Provider $provider): array
    {
        return [
            TextInput::make('name')
                ->label('models.destinations.name')
                ->translateLabel()
                ->unique(column: 'name', modifyRuleUsing: fn(Unique $rule, Get $get) => $rule
                    ->where('postcode', $get('postcode'))
                )
                ->placeholder(fn() => __('models.destinations.form.name_placeholder'))
                ->autocapitalize('words')
                ->required(),
            PostcodeFieldSet::make()
                ->configurePostcodeFieldsUsing(fn(TextInput $postcode_field) => $postcode_field
                    ->default($provider->postcode)->required())
                ->configureCityFieldsUsing(fn(TextInput $city_field) => $city_field
                    ->default($provider->city)->required())
                ->configureStateFieldsUsing(fn(Select $state_field) => $state_field
                    ->default($provider->state)->required()->columnSpanFull()),
        ];
    }
}
