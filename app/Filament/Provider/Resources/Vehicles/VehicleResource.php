<?php

namespace App\Filament\Provider\Resources\Vehicles;

use App\Enums\NavigationGroupProvider;
use App\Filament\Provider\Resources\Vehicles\Pages\ManageVehicles;
use App\Filament\Provider\Resources\Vehicles\Schemas\VehicleForm;
use App\Filament\Provider\Resources\Vehicles\Pages\CreateVehicle;
use App\Filament\Provider\Resources\Vehicles\Pages\EditVehicle;
use App\Filament\Provider\Resources\Vehicles\Pages\ListVehicles;
use App\Filament\Provider\Resources\Vehicles\Pages\ViewVehicle;
use App\Filament\Provider\Resources\Vehicles\Schemas\VehicleInfolist;
use App\Filament\Provider\Resources\Vehicles\Tables\VehiclesTable;
use App\Filament\Resources\Vehicles\VehicleResource as BaseVehicleResource;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;
use Waguilar\FilamentGuardian\Concerns\HasResourcePolicy;

class VehicleResource extends BaseVehicleResource
{

    protected static bool $shouldRegisterNavigation = true;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return NavigationGroupProvider::Operations;
    }

    public static function form(Schema $schema): Schema
    {
        return VehicleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VehicleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehiclesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageVehicles::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->ownedByProvider();
    }
}
