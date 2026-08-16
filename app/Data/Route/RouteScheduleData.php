<?php

namespace App\Data\Route;

use App\Enums\RouteScheduleStatusEnum;
use App\Enums\RouteStatusEnum;
use App\Models\User;
use Filament\Facades\Filament;

class RouteScheduleData
{
    public static function prepareForCreate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();

        return [
            'name' => $data['name'],
            'provider_id' => $user->provider->getKey(),
            'vehicle_id' => $data['vehicle_id'],
            'session' => $data['session'],
            'status' => RouteScheduleStatusEnum::INACTIVE,
        ];
    }

    public static function prepareForUpdate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();

        return [
            'name' => $data['name'],
            'vehicle_id' => $data['vehicle_id'],
            'session' => $data['session'],
        ];
    }
}
