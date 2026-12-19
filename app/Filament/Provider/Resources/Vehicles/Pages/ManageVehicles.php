<?php

namespace App\Filament\Provider\Resources\Vehicles\Pages;

use App\Filament\Provider\Resources\Vehicles\VehicleResource;
use Filament\Resources\Pages\ManageRecords;

class ManageVehicles extends ManageRecords
{
    protected static string $resource = VehicleResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
