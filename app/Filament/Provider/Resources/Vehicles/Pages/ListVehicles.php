<?php

namespace App\Filament\Provider\Resources\Vehicles\Pages;

use App\Filament\Provider\Resources\Vehicles\VehicleResource;
use App\Traits\HasIconHeading;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVehicles extends ListRecords
{
    use HasIconHeading;

    protected static string $resource = VehicleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
