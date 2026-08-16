<?php

namespace App\Models;

use App\Enums\RouteScheduleSegmentEnum;
use App\Enums\RouteScheduleSessionEnum;
use App\Enums\RouteScheduleStatusEnum;
use App\Traits\HasProviderOwnership;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $name
 * @property int $provider_id
 * @property int $vehicle_id
 * @property Vehicle $vehicle
 * @property Provider $provider
 * @property RouteScheduleSessionEnum $session
 * @property RouteScheduleStatusEnum $status
 * @property Collection $routes
 * @property Collection<RouteScheduleSegment> $routeScheduleSegments
 */
class RouteSchedule extends Model
{
    use HasProviderOwnership;

    protected $with = [];

    protected $fillable = [
        'name',
        'provider_id',
        'vehicle_id',
        'session',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'session' => RouteScheduleSessionEnum::class,
            'status' => RouteScheduleStatusEnum::class,
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(RouteScheduleRoute::class)->chaperone();
    }

    public function routeScheduleSegments(): HasMany
    {
        return $this->hasMany(RouteScheduleSegment::class)
            ->chaperone();
    }
}
