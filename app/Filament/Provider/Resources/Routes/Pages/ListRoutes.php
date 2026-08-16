<?php

namespace App\Filament\Provider\Resources\Routes\Pages;

use App\Filament\Provider\Resources\Routes\RouteResource;
use App\Traits\HasIconHeading;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListRoutes extends ListRecords
{
    use HasIconHeading;

    protected static string $resource = RouteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTitle(): Htmlable|string
    {
        return __('models.routes.label_navigation');
    }
}
