<?php

namespace App\Models;

use App\Enums\LocationTypeEnum;
use App\Enums\MalaysiaStateEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $name
 * @property LocationTypeEnum $type
 * @property integer $postcode
 * @property string $city
 * @property MalaysiaStateEnum $state
 */
class Location extends Model
{
    protected $appends = ['option_label'];

    protected $with = [
        'provider',
    ];

    protected $fillable = [
        'name',
        'type',
        'postcode',
        'city',
        'state',
        'latitude',
        'longitude',
        'provider_id',
    ];

    protected function casts(): array
    {
        return [
            'type' => LocationTypeEnum::class,
            'postcode' => 'integer',
            'state' => MalaysiaStateEnum::class,
        ];
    }

    public function provider():BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function route_stops(): HasMany
    {
        return $this->hasMany(RouteStop::class);
    }

    protected function optionLabel(): Attribute
    {
        return new Attribute(
            get: fn() => "<div>{$this->name}</div><span class='text-gray-600 dark:text-gray-400'>{$this->city}, {$this->state->getLabel()}</span>"

        );
    }
}
