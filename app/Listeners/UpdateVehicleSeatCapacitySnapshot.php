<?php

namespace App\Listeners;

use App\Events\RouteScheduleVehicleChange;
use App\Models\RouteSegmentCapacitySnapshot;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class UpdateVehicleSeatCapacitySnapshot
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
    public function handle(RouteScheduleVehicleChange $event): void
    {
        //Should fetch all related route segment capacity snapshots and update vehicle seat_capacity
        $snapshots = RouteSegmentCapacitySnapshot::query()->where('vehicle_id', $event->oldVehicleId)->get();
        try {
            DB::transaction(function () use ($snapshots, $event) {
                $snapshots->map(function (RouteSegmentCapacitySnapshot $snapshot) use ($event) {
                    $snapshot->vehicle_id = $event->newVehicle->getKey();
                    $snapshot->seat_capacity = $event->newVehicle->seat_capacity;
                    $snapshot->save();
                    return $snapshot;
                });
            });
        } catch (Throwable $exception) {
            Log::channel('listener')->error($exception->getMessage(), $exception->getTrace());
        }



    }
}
