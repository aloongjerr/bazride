<?php

namespace App\Data\Route;

use App\Enums\RouteStatusEnum;
use App\Models\Destination;
use App\Models\Location;
use App\Models\Provider;
use App\Models\Route;
use App\Models\User;
use Filament\Facades\Filament;

class RouteData
{
    public static function prepareForCreate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();

        return [
            'name' => static::generateRouteName($data['location_id'], $data['destination_id']),
            'provider_id' => $user->provider->getKey(),
            'location_id' => $data['location_id'],
            'destination_id' => $data['destination_id'],
            'one_way_fee_amount' => $data['one_way_fee_amount'],
            'round_trip_fee_amount' => $data['round_trip_fee_amount'],
            'is_negotiable' => $data['is_negotiable'],
            'negotiation_notes' => $data['negotiation_notes'] ?? null,
            'remarks' => $data['remarks'],
            'status' => RouteStatusEnum::ACTIVE,
        ];
    }

    public static function prepareForUpdate(array $data): array
    {
        return [
            'name' => static::generateRouteName($data['location_id'], $data['destination_id']),
            'location_id' => $data['location_id'],
            'destination_id' => $data['destination_id'],
            'one_way_fee_amount' => $data['one_way_fee_amount'],
            'round_trip_fee_amount' => $data['round_trip_fee_amount'],
            'is_negotiable' => $data['is_negotiable'],
            'negotiation_notes' => $data['negotiation_notes'] ?? null,
            'remarks' => $data['remarks'],
        ];
    }

    protected static function generateRouteName(int $location_id, int $destination_id): string
    {
        $location = Location::query()->select('id', 'name')->find($location_id);
        $destination = Destination::query()->select('id', 'name')->find($destination_id);

        $route_name = str("{$location->name} → {$destination->name}")->title();

        return $route_name->value();
    }

}
