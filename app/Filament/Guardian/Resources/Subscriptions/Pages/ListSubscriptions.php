<?php

namespace App\Filament\Guardian\Resources\Subscriptions\Pages;

use App\Filament\Guardian\Resources\Subscriptions\SubscriptionResource;
use App\Traits\HasIconHeading;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListSubscriptions extends ListRecords
{
    use HasIconHeading;
    protected static string $resource = SubscriptionResource::class;

    public function getTitle(): Htmlable|string
    {
        return __('models.route_subscriptions.label_navigation.guardian');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
