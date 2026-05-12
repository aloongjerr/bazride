<?php

namespace App\Models;

use App\Casts\AsCurrency;
use App\Casts\AsTime;
use App\Enums\RouteStatusEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $display_name
 * @property FetchArea $fetch_area
 * @property Destination $destination
 * @property Provider $provider
 * @property integer $capacity
 * @property array $fee_structure
 */
class Route extends Model
{
    protected $with = [
        'provider',
    ];

    protected $fillable = [
        'provider_id',
        'vehicle_id',
        'name',
        'user_id',
        'one_way_fee_amount',
        'round_trip_fee_amount',
        'is_negotiable',
        'negotiation_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'one_way_fee_amount' => AsCurrency::class,
            'round_trip_fee_amount' => AsCurrency::class,
            'is_negotiable' => 'boolean',
            'status' => RouteStatusEnum::class,
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function route_trips(): HasMany
    {
        return $this->hasMany(RouteTrip::class);
    }
}
