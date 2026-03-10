<?php

namespace App\Models;

use App\Casts\AsTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Route extends Model
{
    protected $fillable = [
        'fee',
        'capacity',
        'pickup_time',
        'additional_instruction',
    ];

    protected function casts(): array
    {
        return [
            'pickup_time' => AsTime::class,
        ];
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
