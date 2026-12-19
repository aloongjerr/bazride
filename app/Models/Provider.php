<?php

namespace App\Models;

use App\Enums\MalaysiaStateEnum;
use App\Enums\ProviderTypeEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property User $user
 * @property ProviderTypeEnum $type
 * @property string $business_name
 * @property string $ssm
 * @property integer $postcode
 * @property string $city
 * @property MalaysiaStateEnum $state
 * @property LegalDocument $legalDocument
 * @property Collection<Route> $routes
 * @property Collection<Location> $locations
 * @property Collection<Vehicle> $vehicles
 * @property Vehicle $vehicle
 * @property Collection<RouteSchedule> $routeSchedules
 * @property Collection<RouteSubscription> $routeSubscriptions
 */
class Provider extends Model
{
    protected $with = [];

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
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => ProviderTypeEnum::class,
            'postcode' => 'integer',
            'state' => MalaysiaStateEnum::class,
            'tnc_accepted' => 'boolean',
            'status' => UserStatusEnum::class,
        ];
    }

    #[Scope]
    public function active(Builder $query):void
    {
        $query->where('status', UserStatusEnum::ACTIVE);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function legalDocument(): BelongsTo
    {
        return $this->belongsTo(LegalDocument::class);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class)
            ->chaperone();
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class)
            ->chaperone();
    }

    public function routeSchedules(): HasMany
    {
        return $this->hasMany(RouteSchedule::class)
            ->chaperone();
    }

    public function routeSubscriptions(): HasMany
    {
        return $this->hasMany(RouteSubscription::class)
            ->chaperone();
    }

    public function vehicles():HasMany
    {
        return $this->hasMany(Vehicle::class)
            ->chaperone();
    }

    public function vehicle(): HasOne
    {
        return $this->hasOne(Vehicle::class);
    }
}
