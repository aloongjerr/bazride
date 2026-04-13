<?php

namespace App\Models;

use App\Casts\AsTime;
use App\Enums\LocationTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteStop extends Model
{
    protected $with = [
        'route',
        'location',
    ];

    protected $fillable = [
        'route_id',
        'location_id',
        'type',
        'stop_order',
        'eta',
    ];

    protected function casts(): array
    {
        return [
            'type' => LocationTypeEnum::class,
            'stop_order' => 'integer',
            'eta' => AsTime::class,
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
