<?php

namespace App\Filament\Resources\RouteSubscriptions\Pages;

use App\Filament\Resources\RouteSubscriptions\RouteSubscriptionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRouteSubscription extends EditRecord
{
    protected static string $resource = RouteSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
