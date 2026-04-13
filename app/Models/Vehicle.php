<?php

namespace App\Models;

use App\Enums\VehicleStatusEnum;
use App\Enums\VehicleTypeEnum;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $plate_no
 * @property integer $seat_capacity
 * @property VehicleTypeEnum $type
 */
class Vehicle extends Model
{
    protected $with = [];

    protected $fillable = [
        'provider_id',
        'plate_no',
        'type',
        'seat_capacity',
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
    public function isOwned(Builder $query, User $user = null): void
    {
        if(is_null($user)) {
            /** @var User $user */
            $user = Filament::auth()->user();
        }

        $provider = $user->provider;
        $query->where('provider_id', $provider->getKey());
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }
}
