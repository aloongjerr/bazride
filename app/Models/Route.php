<?php

namespace App\Models;

use App\Casts\AsTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'destination',
        'fetch_area',
        'provider',
    ];

    protected $fillable = [
        'sort',
        'name',
        'fetch_area_id',
        'destination_id',
        'fee_structure',
        'capacity',
        'pickup_time',
        'provider_id',
        'additional_instruction',
    ];

    protected function casts(): array
    {
        return [
            'fee_structure' => 'array',
            'pickup_time' => AsTime::class,
        ];
    }

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => __('models.routes.display_name', [
                'destination' => $this->destination->name,
                'fetch_area' => $this->fetch_area->name
            ]),
        );
    }

    public function fetch_area(): BelongsTo
    {
        return $this->belongsTo(FetchArea::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }
}
