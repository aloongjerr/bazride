<?php

namespace App\Models;

use App\Casts\AsPendingUser;
use App\Enums\GuardianStatusEnum;
use App\Enums\MalaysiaStateEnum;
use App\ValueObjects\PendingUser;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * @property User|PendingUser|null $user
 * @property PendingUser $pending_user
 * @property string|null $address
 * @property integer|null $postcode
 * @property string|null $city
 * @property MalaysiaStateEnum $state
 * @property string $phone
 * @property int $created_by_id
 * @property User $createdBy
 * @property GuardianStatusEnum $status
 * @property bool|null $tnc_accepted
 * @property int|null $legal_document_id
 * @property Carbon|mixed $invited_at
 * @property Carbon|mixed $registered_at
 */
class Guardian extends Model
{
    protected $with = [
        'createdBy'
    ];

    protected $fillable = [
        'user_id',
        'pending_user',
        'address',
        'postcode',
        'city',
        'state',
        'phone',
        'created_by_id',
        'tnc_accepted',
        'legal_document_id',
        'status',
        'invited_at',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'pending_user' => AsPendingUser::class,
            'postcode' => 'integer',
            'state' => MalaysiaStateEnum::class,
            'tnc_accepted' => 'boolean',
            'status' => GuardianStatusEnum::class,
            'invited_at' => 'datetime',
            'registered_at' => 'datetime',
        ];
    }

    public function getUserAttribute()
    {
        return !is_null($this->attributes['user_id']) ? $this->getRelationValue('user') : $this->temp_user;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function legalDocument(): BelongsTo
    {
        return $this->belongsTo(LegalDocument::class);
    }

    public function children() : HasMany
    {
        return $this->hasMany(Student::class, 'guardian_id')
            ->chaperone();
    }

    public function payable_subscriptions(): MorphMany
    {
        return $this->morphMany(RouteSubscription::class, 'payable')
            ->chaperone();
    }
}
