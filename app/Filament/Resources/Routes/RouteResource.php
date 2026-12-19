<?php

namespace App\Filament\Resources\Routes;

use App\Enums\NavigationGroupNakhoda;
use App\Enums\NavigationGroupProvider;
use App\Filament\Resources\Routes\Pages\CreateRoute;
use App\Filament\Resources\Routes\Pages\EditRoute;
use App\Filament\Resources\Routes\Pages\ListRoutes;
use App\Filament\Resources\Routes\Pages\ViewRoute;
use App\Filament\Resources\Routes\Schemas\RouteForm;
use App\Filament\Resources\Routes\Schemas\RouteInfolist;
use App\Filament\Resources\Routes\Tables\RoutesTable;
use App\Models\Route;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RouteResource extends Resource
{
    protected static ?string $model = Route::class;

    protected static string|BackedEnum|null $navigationIcon = 'tabler-route';

    protected static ?string $recordTitleAttribute = 'name';
    protected static ?int $navigationSort = 62;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return NavigationGroupNakhoda::Providers;
    }


    public static function getLabel(): ?string
    {
        return __('models.routes.label');
    }

    public static function getPluralLabel(): ?string
    {
        return __('models.routes.label_plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('models.routes.label_plural');
    }

    public static function infolist(Schema $schema): Schema
    {
        return RouteInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoutesTable::configure($table);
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
            'index' => ListRoutes::route('/'),
            'view' => ViewRoute::route('/{record}'),
        ];
    }
}
