<?php

namespace App\Filament\Provider\Resources\Vehicles\Pages;

use App\Data\Vehicle\VehicleData;
use App\Filament\Provider\Resources\Vehicles\VehicleResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateVehicle extends CreateRecord
{
    protected static string $resource = VehicleResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return VehicleData::prepareForCreate($data);
    }
}
