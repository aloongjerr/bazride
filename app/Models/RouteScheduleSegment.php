<?php

namespace App\Models;

use App\Casts\AsCurrency;
use App\Enums\RouteScheduleSegmentEnum;
use App\Enums\RouteStatusEnum;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property RouteSchedule $routeSchedule
 * @property RouteScheduleSegmentEnum $segment
 * @property Collection $routeScheduleStops
 */
class RouteScheduleSegment extends Model
{
    protected $with = [];

    protected $fillable = [
        'route_schedule_id',
        'segment',
    ];

    protected function casts(): array
    {
        return [
            'segment' => RouteScheduleSegmentEnum::class,
        ];
    }

    public function routeSchedule(): BelongsTo
    {
        return $this->belongsTo(RouteSchedule::class);
    }

    public function routeScheduleStops(): HasMany
    {
        return $this->hasMany(RouteScheduleStop::class)
            ->orderBy('sequence')
            ->chaperone();
    }

    public function toSchoolRouteSubscriptions(): HasMany
    {
        return $this->hasMany(RouteSchedule::class, 'to_school_segment_id')
            ->chaperone();
    }
    public function fromSchoolRouteSubscriptions(): HasMany
    {
        return $this->hasMany(RouteSchedule::class, 'from_school_segment_id')
            ->chaperone();
    }
    public function routeSegmentCapacitySnapshots(): HasMany
    {
        return $this->hasMany(RouteSegmentCapacitySnapshot::class)
            ->chaperone();
    }
}
