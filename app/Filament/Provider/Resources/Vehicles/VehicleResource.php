<?php

namespace App\Filament\Provider\Resources\Vehicles;

use App\Enums\NavigationGroupProvider;
use App\Filament\Provider\Resources\Vehicles\Pages\CreateVehicle;
use App\Filament\Provider\Resources\Vehicles\Pages\EditVehicle;
use App\Filament\Provider\Resources\Vehicles\Pages\ListVehicles;
use App\Filament\Provider\Resources\Vehicles\Pages\ViewVehicle;
use App\Filament\Provider\Resources\Vehicles\Schemas\VehicleForm;
use App\Filament\Provider\Resources\Vehicles\Schemas\VehicleInfolist;
use App\Filament\Provider\Resources\Vehicles\Tables\VehiclesTable;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;
    protected static string|BackedEnum|null $navigationIcon = 'mdi-bus-multiple';
    protected static ?string $recordTitleAttribute = 'plate_no';
    protected static ?int $navigationSort = 53;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return NavigationGroupProvider::Operations;
    }

    public static function getLabel(): ?string
    {
        return __('models.vehicles.label');
    }

    public static function getPluralLabel(): ?string
    {
        return __('models.vehicles.label_plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('models.vehicles.label_navigation');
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVehicles::route('/'),
            'create' => CreateVehicle::route('/create'),
            'view' => ViewVehicle::route('/{record}'),
            'edit' => EditVehicle::route('/{record}/edit'),
        ];
    }
}
