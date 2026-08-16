<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $route_schedule_segment_id
 * @property int $vehicle_id
 * @property int $seat_capacity
 * @property int $used_capacity
 * @property int $available_capacity
 *
 * @property RouteScheduleSegment $routeScheduleSegment
 * @property Vehicle $vehicle
 */
class RouteSegmentCapacitySnapshot extends Model
{
    protected $fillable = [
        'route_schedule_segment_id',
        'vehicle_id',
        'seat_capacity',
        'used_capacity',
    ];

    public function routeScheduleSegment():BelongsTo
    {
        return $this->belongsTo(RouteScheduleSegment::class);
    }

    public function vehicle():BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
