<?php

namespace App\Listeners;

use App\Enums\RouteSubscriptionTypeEnum;
use App\Events\RouteSubscriptionStatusTerminated;
use App\Models\RouteSegmentCapacitySnapshot;
use App\Models\RouteSubscription;
use App\Models\Vehicle;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class DecreaseSegmentSeatCapacitySnapshot
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(RouteSubscriptionStatusTerminated $event): void
    {
        $type = $event->routeSubscription->type;
        $schedule = $event->routeSchedule;

        match ($type) {
            RouteSubscriptionTypeEnum::TO_SCHOOL => $this->decrease($schedule->vehicle,$event->routeSubscription->to_school_segment_id),
            RouteSubscriptionTypeEnum::FROM_SCHOOL => $this->decrease($schedule->vehicle,$event->routeSubscription->from_school_segment_id),
            RouteSubscriptionTypeEnum::ROUND_TRIP => $this->decreaseBothSegmentCapacity($schedule->vehicle,$event->routeSubscription),
        };
    }

    private function decreaseBothSegmentCapacity(Vehicle $vehicle, RouteSubscription $subscription): void
    {
        $this->decrease($vehicle,$subscription->to_school_segment_id);
        $this->decrease($vehicle,$subscription->from_school_segment_id);
    }

    private function decrease(Vehicle $vehicle,?int $segmentId): void
    {
        if (!$segmentId) return;

        $snapshot = RouteSegmentCapacitySnapshot::query()
            ->firstOrCreate([
                'route_schedule_segment_id' => $segmentId,
                'vehicle_id' => $vehicle->getKey()
            ],[
                'seat_capacity' => $vehicle->seat_capacity,
                'used_capacity' => 0,
            ]);

        $snapshot->decrement('used_capacity');
    }
}
