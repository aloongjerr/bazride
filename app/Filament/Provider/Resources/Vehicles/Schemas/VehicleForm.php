<?php

namespace App\Filament\Provider\Resources\Vehicles\Schemas;

use App\Enums\VehicleStatusEnum;
use App\Enums\VehicleTypeEnum;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {

        return $schema
            ->components(static::getFormComponents())
            ->columns([
                'sm' => 2
            ]);
    }

    public static function getFormComponents(): array
    {
        return [
            TextInput::make('plate_no')
                ->label('models.vehicles.plate_no')
                ->translateLabel()
                ->placeholder(fn() => __('models.vehicles.form.plate_number_placeholder'))
                ->required()
                ->columnSpanFull(),
            Select::make('type')
                ->label('models.vehicles.type')
                ->translateLabel()
                ->options(VehicleTypeEnum::class)
                ->native(false)
                ->required(),
            TextInput::make('seat_capacity')
                ->label('models.vehicles.seat_capacity')
                ->translateLabel()
                ->prefixIcon('mdi-seat')
                ->integer()
                ->default(15)
                ->required(),
        ];
    }
}
