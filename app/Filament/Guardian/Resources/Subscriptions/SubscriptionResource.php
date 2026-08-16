<?php

namespace App\Filament\Guardian\Resources\Subscriptions;

use App\Filament\Guardian\Resources\Subscriptions\Pages\CreateSubscription;
use App\Filament\Guardian\Resources\Subscriptions\Pages\EditSubscription;
use App\Filament\Guardian\Resources\Subscriptions\Pages\ListSubscriptions;
use App\Filament\Guardian\Resources\Subscriptions\Pages\ViewSubscription;
use App\Filament\Guardian\Resources\Subscriptions\Schemas\SubscriptionForm;
use App\Filament\Guardian\Resources\Subscriptions\Schemas\SubscriptionInfolist;
use App\Filament\Guardian\Resources\Subscriptions\Tables\SubscriptionsTable;
use App\Filament\Resources\RouteSubscriptions\RouteSubscriptionResource;
use App\Models\RouteSubscription;
use App\Traits\HasIconHeading;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class SubscriptionResource extends RouteSubscriptionResource
{

    protected static string|BackedEnum|null $navigationIcon = 'tabler-contract';

    protected static ?int $navigationSort = 71;

    public static function getLabel(): ?string
    {
        return __('models.route_subscriptions.label.guardian');
    }

    public static function getPluralLabel(): ?string
    {
        return __('models.route_subscriptions.label_plural.guardian');
    }

    public static function getNavigationLabel(): string
    {
        return __('models.route_subscriptions.label_navigation.guardian');
    }


    public static function form(Schema $schema): Schema
    {
        return SubscriptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SubscriptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubscriptionsTable::configure($table);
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
            'index' => ListSubscriptions::route('/'),
            'create' => CreateSubscription::route('/create'),
            'view' => ViewSubscription::route('/{record}'),
            'edit' => EditSubscription::route('/{record}/edit'),
        ];
    }
}
