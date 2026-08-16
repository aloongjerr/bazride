<?php

namespace App\Models;

use App\Enums\MalaysiaStateEnum;
use App\Traits\HasPostcodeOptionLabel;
use App\Traits\HasProviderOwnership;
use Ashiqfardus\LaravelFuzzySearch\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property string $name
 * @property string $postcode
 * @property string $city
 * @property MalaysiaStateEnum $state
 * @property int $provider_id
 * @property Provider $provider
 */
class Location extends Model
{
    use HasPostcodeOptionLabel, HasProviderOwnership, Searchable;

    protected $fillable = [
        'name',
        'postcode',
        'city',
        'state',
        'latitude',
        'longitude',
        'provider_id',
    ];

    protected array $searchable = [
        'columns' => [
            'name' => 10,
        ],
        'algorithm' => 'levenshtein',
        'typo_tolerance' => 3,
    ];

    protected function casts(): array
    {
        return [
            'state' => MalaysiaStateEnum::class,
        ];
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class)
            ->chaperone();
    }

    public function routeScheduleStops(): MorphMany
    {
        return $this->morphMany(RouteScheduleStop::class, 'pointable');
    }

}
