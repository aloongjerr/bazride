<?php

namespace App\Rules;

use App\Models\RouteScheduleSegment;
use App\Models\Vehicle;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class SufficientVehicleCapacity implements ValidationRule
{
    public function __construct(
        protected ?int $routeScheduleId = null
    ) {
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value || !$this->routeScheduleId) {
            return;
        }

        $vehicle = Vehicle::find($value);

        if (!$vehicle) {
            return;
        }

        $segments = RouteScheduleSegment::query()
            ->where('route_schedule_id', $this->routeScheduleId)
            ->with('routeSegmentCapacitySnapshots')
            ->get();

        foreach ($segments as $segment) {
            $snapshot = $segment->routeSegmentCapacitySnapshots->first();

            if ($snapshot && $snapshot->used_capacity > $vehicle->seat_capacity) {
                $fail('validation.sufficient_vehicle_capacity')
                    ->translate([
                        'segment' => $segment->segment->getLabel(),
                        'used' => $snapshot->used_capacity,
                        'capacity' => $vehicle->seat_capacity,
                    ]);
            }
        }
    }
}
