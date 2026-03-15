<?php

namespace App\Models;

use App\Enums\VehicleStatusEnum;
use App\Enums\VehicleTypeEnum;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $plate_number
 * @property integer $seat_capacity
 */
class Vehicle extends Model
{
    protected $with = [];

    protected $fillable = [
        'name',
        'plate_number',
        'type',
        'seat_capacity',
        'user_id',
        'provider_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => VehicleTypeEnum::class,
            'status' => VehicleStatusEnum::class,
        ];
    }

    #[Scope]
    public function isOwned(Builder $query): void
    {
        /** @var Provider $provider */
        $provider = Filament::auth()->user()->provider;
        $query->where('provider_id', $provider->getKey());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }
}
