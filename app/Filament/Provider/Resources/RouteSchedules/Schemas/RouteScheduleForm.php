<?php

namespace App\Filament\Provider\Resources\RouteSchedules\Schemas;

use App\Data\Vehicle\VehicleData;
use App\Enums\RouteScheduleSessionEnum;
use App\Filament\Provider\Resources\Vehicles\Schemas\VehicleForm;
use App\Models\RouteSchedule;
use App\Models\Vehicle;
use App\Rules\SufficientVehicleCapacity;
use App\Traits\Location\HasLocationForm;
use App\Traits\Route\HasRouteForm;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;

class RouteScheduleForm
{
    use HasRouteForm, HasLocationForm;

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->placeholder(__('models.route_schedules.form.placeholder.name'))
                    ->columnSpanFull()
                    ->required()
                    ->disabledOn('manage'),
                Select::make('session')
                    ->options(RouteScheduleSessionEnum::class)
                    ->native(false)
                    ->required()
                    ->disabledOn('manage'),
                Select::make('vehicle_id')
                    ->relationship('vehicle', 'plate_no', function (Builder $query) {
                        $query->isActive();
                    })
                    ->getOptionLabelFromRecordUsing(fn(Vehicle $record) => $record->option_label)
                    ->createOptionForm(VehicleForm::getFormComponents())
                    ->createOptionUsing(fn(array $data) => static::createVehicleOptionUsing($data))
                    ->allowHtml()
                    ->searchable()
                    ->preload()
                    ->unique(modifyRuleUsing: fn(Unique $rule, Get $get) => $rule->where('session', $get('session')))
                    ->rule(fn(?RouteSchedule $record) => new SufficientVehicleCapacity($record?->getKey()))
                    ->required()
                    ->disabledOn('manage'),

            ]);
    }

    public static function createVehicleOptionUsing(array $data): int
    {
        $location = Vehicle::query()->create(VehicleData::prepareForCreate($data));

        return $location->getKey();
    }

}
