<?php

namespace App\Models;

use App\Casts\AsCurrency;
use App\Enums\RouteSubscriptionStatusEnum;
use App\Enums\RouteSubscriptionTypeEnum;
use App\Services\RouteSubscriptionStatusService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property RouteSubscriptionTypeEnum $type
 * @property int $to_school_segment_id
 * @property int $from_school_segment_id
 * @property float $fee_amount
 * @property Carbon|mixed $started_at
 * @property Carbon|mixed $active_at
 * @property Carbon|mixed $ended_at
 * @property RouteSubscriptionStatusEnum $status
 * @property Carbon|mixed $negotiation_requested_at
 * @property float $negotiation_fee_amount
 *
 * @property Student $student
 * @property Provider $provider
 * @property Route $route
 * @property RouteScheduleSegment $toSchoolSegment
 * @property RouteScheduleSegment $fromSchoolSegment
 * @property self|null $previousSubscription
 * @property self|null $nextSubscription
 */
class RouteSubscription extends Model
{
    protected $fillable = [
        'passenger_id',
        'provider_id',
        'route_id',
        'type',
        'to_school_segment_id',
        'from_school_segment_id',
        'fee_amount',
        'initiated_by',
        'started_at',
        'active_at',
        'ended_at',
        'status',
        'negotiation_requested_at',
        'negotiation_fee_amount',
        'on_negotiation_rejected_status',
    ];

    protected function casts(): array
    {
        return [
            'type' => RouteSubscriptionTypeEnum::class,
            'status' => RouteSubscriptionStatusEnum::class,
            'fee_amount' => AsCurrency::class,
            'negotiation_fee_amount' => AsCurrency::class,
            'started_at' => 'date',
            'active_at' => 'date',
            'ended_at' => 'date',
            'on_negotiation_rejected_status' => 'date',
        ];
    }

    public function passenger(): BelongsTo
    {
        return $this->belongsTo(Passenger::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function toSchoolSegment(): BelongsTo
    {
        return $this->belongsTo(RouteScheduleSegment::class, 'to_school_segment_id');
    }

    public function fromSchoolSegment(): BelongsTo
    {
        return $this->belongsTo(RouteScheduleSegment::class, 'from_school_segment_id');
    }

    public function previousSubscription(): BelongsTo
    {
        return $this->belongsTo(self::class, 'previous_subscription_id');
    }

    public function nextSubscription(): HasOne
    {
        return $this->hasOne(self::class, 'previous_subscription_id')
            ->chaperone();
    }

    public function isDraft(): bool
    {
        return $this->status === RouteSubscriptionStatusEnum::GUARDIAN_DRAFT
            || $this->status === RouteSubscriptionStatusEnum::PROVIDER_DRAFT;
    }
    public function isActive(): bool
    {
        return $this->status === RouteSubscriptionStatusEnum::ACTIVE;
    }
    public function isTransferred(): bool
    {
        return $this->status === RouteSubscriptionStatusEnum::TRANSFERRED;
    }
    public function isCancelled(): bool
    {
        return $this->status === RouteSubscriptionStatusEnum::CANCELLED;
    }
    public function isTerminated(): bool
    {
        return $this->status === RouteSubscriptionStatusEnum::TERMINATED;
    }
    public function isNegotiationRequested(): bool
    {
        return $this->status === RouteSubscriptionStatusEnum::NEGOTIATION_REQUESTED;
    }
    public function isOneWay(): bool
    {
        return $this->type !== RouteSubscriptionTypeEnum::ROUND_TRIP;
    }
    public function isRoundTrip(): bool
    {
        return $this->type === RouteSubscriptionTypeEnum::ROUND_TRIP;
    }

    public function canActivate()
    {
        return $this->status === RouteSubscriptionStatusEnum::ACTIVE;
    }

    public function canTerminate(): bool
    {
        return $this->isActive();
    }
    public function canTransfer(): bool
    {
        return $this->isActive();
    }

    public function canCancel(): bool
    {
        return $this->isDraft();
    }

    public function statusServices(): RouteSubscriptionStatusService
    {
        return new RouteSubscriptionStatusService($this);
    }
}
