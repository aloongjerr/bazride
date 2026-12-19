<?php

namespace App\Filament\Resources\Vehicles;

use App\Enums\NavigationGroupNakhoda;
use App\Enums\RoleEnum;
use App\Filament\Resources\Providers\Pages\ViewProvider;
use App\Filament\Resources\Vehicles\Pages\ManageVehicles;
use App\Filament\Resources\Vehicles\Schemas\VehiclesInfolist;
use App\Filament\Resources\Vehicles\Tables\VehiclesTable;
use App\Models\User;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class VehicleResource extends Resource
{

    protected static ?string $model = Vehicle::class;

    protected static string|BackedEnum|null $navigationIcon = 'mdi-bus-multiple';
    protected static ?string $recordTitleAttribute = 'plate_no';
    protected static ?int $navigationSort = 63;

    protected static bool $shouldRegisterNavigation = false;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return NavigationGroupNakhoda::Providers;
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

    public static function table(Table $table): Table
    {
        return VehiclesTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VehiclesInfolist::configure($schema);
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
            ->active();
    }

    public static function canAccess(): bool
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();
        return $user->hasRole(RoleEnum::PROVIDER->value);
    }
}
