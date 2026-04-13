<?php

namespace App\Models;

use App\Enums\MalaysiaStateEnum;
use App\Enums\ProviderTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property integer $postcode
 * @property string $city
 * @property MalaysiaStateEnum $state
 */
class Provider extends Model
{
    protected $with = [
        'user',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'business_name',
        'ssm',
        'address',
        'postcode',
        'city',
        'state',
        'phone',
        'fax',
        'website',
        'tnc_accepted',
        'legal_document_id',
    ];

    protected function casts(): array
    {
        return [
            'type' => ProviderTypeEnum::class,
            'password' => 'hashed',
            'postcode' => 'integer',
            'state' => MalaysiaStateEnum::class,
            'tnc_accepted' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function legal_document(): BelongsTo
    {
        return $this->belongsTo(LegalDocument::class);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }
}
