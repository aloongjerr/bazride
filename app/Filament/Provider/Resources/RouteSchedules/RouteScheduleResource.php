<?php

namespace App\Filament\Provider\Resources\RouteSchedules;

use App\Enums\NavigationGroupProvider;
use App\Filament\Provider\Resources\RouteSchedules\Pages\EditRouteSchedule;
use App\Filament\Provider\Resources\RouteSchedules\Pages\ManageRouteSchedules;
use App\Filament\Provider\Resources\RouteSchedules\Pages\ManageRouteScheduleStops;
use App\Filament\Provider\Resources\RouteSchedules\Pages\ViewRouteSchedule;
use App\Filament\Provider\Resources\RouteSchedules\Schemas\RouteScheduleForm;
use App\Filament\Provider\Resources\RouteSchedules\Schemas\RouteScheduleInfolist;
use App\Filament\Provider\Resources\RouteSchedules\Tables\RouteScheduleTable;
use App\Models\RouteSchedule;
use BackedEnum;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class RouteScheduleResource extends Resource
{
    protected static ?string $model = RouteSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = 'akar-schedule';

    protected static ?string $recordTitleAttribute = 'name';
    protected static ?int $navigationSort = 52;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return NavigationGroupProvider::Operations;
    }

    public static function getLabel(): ?string
    {
        return __('models.route_schedules.label');
    }

    public static function getPluralLabel(): ?string
    {
        return __('models.route_schedules.label_plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('models.route_schedules.label_navigation');
    }

    public static function form(Schema $schema): Schema
    {
        return RouteScheduleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RouteScheduleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RouteScheduleTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageRouteSchedules::route('/'),
            'manage' => ManageRouteScheduleStops::route('/{record}/manage'),
            'view' => ViewRouteSchedule::route('/{record}'),
        ];
    }

}
