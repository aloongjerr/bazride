<?php

namespace App\Filament\Resources\RouteSubscriptions;

use App\Filament\Resources\RouteSubscriptions\Pages\CreateRouteSubscription;
use App\Filament\Resources\RouteSubscriptions\Pages\EditRouteSubscription;
use App\Filament\Resources\RouteSubscriptions\Pages\ListRouteSubscriptions;
use App\Filament\Resources\RouteSubscriptions\Pages\ViewRouteSubscription;
use App\Filament\Resources\RouteSubscriptions\Schemas\RouteSubscriptionForm;
use App\Filament\Resources\RouteSubscriptions\Schemas\RouteSubscriptionInfolist;
use App\Filament\Resources\RouteSubscriptions\Tables\RouteSubscriptionsTable;
use App\Models\RouteSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RouteSubscriptionResource extends Resource
{
    protected static ?string $model = RouteSubscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'route.name';

    public static function form(Schema $schema): Schema
    {
        return RouteSubscriptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RouteSubscriptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RouteSubscriptionsTable::configure($table);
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
            'index' => ListRouteSubscriptions::route('/'),
            'create' => CreateRouteSubscription::route('/create'),
            'view' => ViewRouteSubscription::route('/{record}'),
            'edit' => EditRouteSubscription::route('/{record}/edit'),
        ];
    }
}
