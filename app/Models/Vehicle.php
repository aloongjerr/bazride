<?php

namespace App\Models;

use App\Enums\VehicleStatusEnum;
use App\Enums\VehicleTypeEnum;
use App\Traits\HasProviderOwnership;
use Ashiqfardus\LaravelFuzzySearch\Traits\Searchable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $plate_no
 * @property VehicleTypeEnum $type
 * @property integer $seat_capacity
 * @property string $option_label
 * @property VehicleStatusEnum $status
 * @property Provider $provider
 */
class Vehicle extends Model
{
    use HasProviderOwnership, Searchable;

    protected $with = [];
    protected $appends = ['option_label'];
    protected $fillable = [
        'provider_id',
        'plate_no',
        'type',
        'seat_capacity',
        'status',
    ];
    protected array $searchable = [
        'columns' => [
            'plate_no' => 10
        ],
        'algorithm' => 'fuzzy',
        'typo_tolerance' => 2,
    ];

    protected function casts(): array
    {
        return [
            'type' => VehicleTypeEnum::class,
            'status' => VehicleStatusEnum::class,
        ];
    }

    #[Scope]
    public function active(Builder $query)
    {
        return $query->where('status', VehicleStatusEnum::ACTIVE);
    }
    #[Scope]
    public function unavailable(Builder $query)
    {
        return $query->where('status', VehicleStatusEnum::UNAVAILABLE);
    }
    #[Scope]
    public function maintenance(Builder $query)
    {
        return $query->where('status', VehicleStatusEnum::MAINTENANCE);
    }

    protected function optionLabel(): Attribute
    {

        return new Attribute(
            get: fn() => "<span>{$this->plate_no}</span> <span class='text-gray-600 dark:text-gray-400'> &bull; {$this->getFormatedTypeLabel()}</span>"
        );
    }

    public function getFormatedTypeLabel() :string
    {
        return $this->type->getLabel() . " &bull; " . __('models.vehicles.table.seat_capacity', ['count' => $this->seat_capacity]);
    }

    public function routeSchedules(): HasMany
    {
        return $this->hasMany(RouteSchedule::class)
            ->chaperone();
    }
    public function routeSegmentCapacitySnapshots(): HasMany
    {
        return $this->hasMany(RouteSegmentCapacitySnapshot::class)
            ->chaperone();
    }
}
