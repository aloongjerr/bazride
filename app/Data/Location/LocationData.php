<?php

namespace App\Data\Location;

use App\Enums\RouteStatusEnum;
use App\Models\User;
use Filament\Facades\Filament;

class LocationData
{
    public static function prepareForCreate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();
        return [
            'name' => str($data['name'])->upper()->value(),
            'postcode' => $data['postcode'],
            'city' => $data['city'],
            'state' => $data['state'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'provider_id' => $user->provider->getKey(),
        ];
    }
}
