<?php

namespace App\Models;

use App\Enums\MalaysiaState;
use App\Enums\ProviderType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property MalaysiaState $state
 */
class Provider extends Model
{
    protected $fillable = [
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
    ];

    protected function casts(): array
    {
        return [
            'type' => ProviderType::class,
            'password' => 'hashed',
            'postcode' => 'integer',
            'state' => MalaysiaState::class,
            'tnc_accepted' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
