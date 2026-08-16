<?php

namespace App\Filament\Resources\RouteSubscriptions\Pages;

use App\Filament\Resources\RouteSubscriptions\RouteSubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRouteSubscriptions extends ListRecords
{
    protected static string $resource = RouteSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
