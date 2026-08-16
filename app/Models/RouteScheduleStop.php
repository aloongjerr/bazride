<?php

namespace App\Models;

use App\Casts\AsTime;
use App\Enums\RouteScheduleSessionEnum;
use App\Enums\RouteScheduleStatusEnum;
use App\Enums\RouteScheduleSegmentEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string $pointable_type
 * @property int $pointable_id
 * @property int $sequence
 * @property string $scheduled_time
 * @property Location | Destination $pointable
 */
class RouteScheduleStop extends Model
{
    protected $with = [];

    protected $fillable = [
        'route_schedule_segment_id',
        'pointable_type',
        'pointable_id',
        'sequence',
        'scheduled_time',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_time' => AsTime::class,
        ];
    }

    public function routeScheduleSegment(): BelongsTo
    {
        return $this->belongsTo(RouteScheduleSegment::class);
    }

    public function pointable(): MorphTo
    {
        return $this->morphTo();
    }


}
