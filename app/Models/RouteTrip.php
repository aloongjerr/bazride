<?php

namespace App\Models;

use App\Casts\AsTime;
use App\Enums\RouteTripSegmentEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class RouteTrip extends Model
{
    protected $with = [
        'route',
    ];

    protected $fillable = [
        'route_id',
        'segment',
        'start_time',
    ];

    protected function casts(): array
    {
        return [
            'segment' => RouteTripSegmentEnum::class,
            'start_time' => AsTime::class,
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function route_stops(): HasMany
    {
        return $this->hasMany(RouteStop::class);
    }

    public function locations(): HasManyThrough
    {
        return $this->hasManyThrough(Location::class, RouteStop::class);
    }
}
