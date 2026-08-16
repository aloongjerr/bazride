<?php

namespace App\Filament\Resources\RouteSubscriptions\Pages;

use App\Filament\Resources\RouteSubscriptions\RouteSubscriptionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRouteSubscription extends ViewRecord
{
    protected static string $resource = RouteSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
