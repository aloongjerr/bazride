<?php

namespace App\Models;

use App\Casts\AsCurrency;
use App\Enums\RouteStatusEnum;
use App\Traits\HasProviderOwnership;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $name
 * @property Provider $provider
 * @property Location $location
 * @property Destination $destination
 * @property boolean $is_negotiable
 * @property RouteStatusEnum $status
 */
class Route extends Model
{
    use HasProviderOwnership;

    protected $with = [];

    protected $fillable = [
        'name',
        'provider_id',
        'location_id',
        'destination_id',
        'one_way_fee_amount',
        'round_trip_fee_amount',
        'is_negotiable',
        'negotiation_notes',
        'remarks',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'one_way_fee_amount' => AsCurrency::class,
            'round_trip_fee_amount' => AsCurrency::class,
            'is_negotiable' => 'boolean',
            'route_order' => 'integer',
            'status' => RouteStatusEnum::class,
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function routeSchedules(): HasMany
    {
        return $this->hasMany(RouteSchedule::class)
            ->chaperone();
    }

    public function routeScheduleStops(): HasMany
    {
        return $this->hasMany(RouteScheduleStop::class)
            ->chaperone();
    }

    public function routeSubscriptions(): HasMany
    {
        return $this->hasMany(RouteSubscription::class)
            ->chaperone();
    }

}
