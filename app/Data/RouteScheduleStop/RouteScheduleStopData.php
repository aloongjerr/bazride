<?php

namespace App\Data\RouteScheduleStop;

use App\Enums\RouteStatusEnum;
use App\Models\Destination;
use App\Models\Location;
use App\Models\Provider;
use App\Models\Route;
use App\Models\User;
use Filament\Facades\Filament;

class RouteScheduleStopData
{
    public static function prepareForCreate(array $data): array
    {
        if(isset($data['id'])) {
            return static::prepareForUpdate($data);
        }

        return [
            'pointable_type' => $data['pointable_type'],
            'pointable_id' => $data['pointable_id'],
            'sequence' => $data['sequence'],
            'scheduled_time' => $data['scheduled_time'],
        ];
    }

    public static function prepareForUpdate(array $data): array
    {
        return [
            'id' => $data['id'],
            'pointable_type' => $data['pointable_type'],
            'pointable_id' => $data['pointable_id'],
            'sequence' => $data['sequence'],
            'scheduled_time' => $data['scheduled_time'],
        ];
    }

}
