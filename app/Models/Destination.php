<?php

namespace App\Models;

use App\Enums\MalaysiaStateEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

/**
 * @property string $name
 * @property integer $postcode
 * @property string $city
 * @property MalaysiaStateEnum $state
 * @property Provider $provider
 */
class Destination extends Model
{
    protected $with = [
        'provider',
    ];

    protected $fillable = [
        'name',
        'postcode',
        'city',
        'state',
    ];

    protected function casts(): array
    {
        return [
            'postcode' => 'integer',
            'state' => MalaysiaStateEnum::class,
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class);
    }
}
