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
        /** @var User $user */
        $user = Filament::auth()->user();
        $provider = $user->provider;

        return $schema
            ->components([
                TextInput::make('name')
                    ->label('models.vehicles.name')
                    ->translateLabel()
                    ->placeholder(fn() => __('models.vehicles.form.name_placeholder'))
                ->required(),
                TextInput::make('plate_number')
                    ->label('models.vehicles.plate_number')
                    ->translateLabel()
                    ->placeholder(fn() => __('models.vehicles.form.plate_number_placeholder'))
                    ->required(),
                Select::make('type')
                    ->label('models.vehicles.type')
                    ->translateLabel()
                    ->options(VehicleTypeEnum::class)
                    ->required(),
                TextInput::make('seat_capacity')
                    ->label('models.vehicles.seat_capacity')
                    ->translateLabel()
                    ->prefixIcon('mdi-seat')
                    ->integer()
                    ->default(15)
                    ->required(),
                Select::make('user_id')
                    ->label('models.vehicles.user_id')
                    ->translateLabel()
                    ->prefixIcon(Heroicon::User)
                    ->relationship('user', 'name', fn(Builder $query) => $query
                        ->whereRelation('provider', 'id', '=', $provider->getKey())
                    )
                    ->required(),
                Select::make('status')
                    ->options(VehicleStatusEnum::class)
                    ->default(VehicleStatusEnum::ACTIVE)
                    ->required(),
            ])
            ->columns(2);
    }
}
