<?php

namespace App\Filament\Provider\Resources\Routes\Pages;

use App\Filament\Provider\Resources\Routes\RouteResource;
use App\Models\Destination;
use App\Models\FetchArea;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateRoute extends CreateRecord
{
    protected static string $resource = RouteResource::class;
    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        /** @var User $user */
        $user = Filament::auth()->user();
        if($user->isProvider()){
            $name = collect([
                $data['destination_id'],
                $data['fetch_area_id'],
                $user->provider->getKey(),
            ])->implode('_');
            $data['name'] = $name;



            $last_route = $user->provider->routes()->orderBy('sort', 'desc')->first();
            $sort = $last_route ? $last_route->sort+1 : 1;
            $data['sort'] = $sort;

            $data['provider_id'] = $user->provider->getKey();

        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
