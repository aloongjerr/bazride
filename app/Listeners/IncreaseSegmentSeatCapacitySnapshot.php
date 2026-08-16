<?php

namespace App\Listeners;

use App\Enums\RouteSubscriptionTypeEnum;
use App\Events\RouteSubscriptionStatusActivated;
use App\Models\RouteSegmentCapacitySnapshot;
use App\Models\RouteSubscription;
use App\Models\Vehicle;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class IncreaseSegmentSeatCapacitySnapshot
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(RouteSubscriptionStatusActivated $event): void
    {
        $type = $event->routeSubscription->type;
        $schedule = $event->routeSchedule;

        match ($type) {
            RouteSubscriptionTypeEnum::TO_SCHOOL => $this->increase($schedule->vehicle,$event->routeSubscription->to_school_segment_id),
            RouteSubscriptionTypeEnum::FROM_SCHOOL => $this->increase($schedule->vehicle,$event->routeSubscription->from_school_segment_id),
            RouteSubscriptionTypeEnum::ROUND_TRIP => $this->increaseBothSegmentCapacity($schedule->vehicle,$event->routeSubscription),
        };
    }

    private function increaseBothSegmentCapacity(Vehicle $vehicle, RouteSubscription $subscription): void
    {
        $this->increase($vehicle,$subscription->to_school_segment_id);
        $this->increase($vehicle,$subscription->from_school_segment_id);
    }

    private function increase(Vehicle $vehicle,?int $segmentId): void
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

        $snapshot->increment('used_capacity');
    }
}
