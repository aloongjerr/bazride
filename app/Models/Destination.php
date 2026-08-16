<?php

namespace App\Models;

use App\Enums\MalaysiaStateEnum;
use App\Traits\HasPostcodeOptionLabel;
use Ashiqfardus\LaravelFuzzySearch\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property string $name
 * @property string $postcode
 * @property string $city
 * @property MalaysiaStateEnum $state
 */
class Destination extends Model
{
    use HasPostcodeOptionLabel, Searchable;

    protected $with = [];

    protected $fillable = [
        'name',
        'postcode',
        'city',
        'state',
        'latitude',
        'longitude',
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

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function routeScheduleStops(): MorphMany
    {
        return $this->morphMany(RouteScheduleStop::class, 'pointable')
            ->chaperone();
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'school_id')
            ->chaperone();
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class)
            ->chaperone();
    }
}
