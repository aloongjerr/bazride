<?php

namespace App\Data\Vehicle;

use App\Enums\RouteStatusEnum;
use App\Enums\VehicleStatusEnum;
use App\Models\User;
use Filament\Facades\Filament;

class VehicleData
{
    public static function prepareForCreate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();
        return [
            'plate_no' => str($data['postcode'])->upper()->value(),
            'type' => $data['type'],
            'seat_capacity' => $data['seat_capacity'],
            'status' => VehicleStatusEnum::ACTIVE,
            'provider_id' => $user->provider->getKey(),
        ];
    }
}
