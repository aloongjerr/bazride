<?php

namespace App\Filament\Provider\Resources\Routes\Pages;

use App\Data\Route\RouteData;
use App\Filament\Provider\Resources\Routes\RouteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRoute extends CreateRecord
{

    protected static string $resource = RouteResource::class;
    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return RouteData::prepareForCreate($data);
    }

}
