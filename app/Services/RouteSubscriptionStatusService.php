<?php

namespace App\Services;

use App\Enums\RouteSubscriptionStatusEnum;
use App\Events\RouteSubscriptionStatusActivated;
use App\Events\RouteSubscriptionStatusTerminated;
use App\Models\RouteSubscription;
use Exception;

class RouteSubscriptionStatusService
{
    public RouteSubscription $routeSubscription;

    public function __construct(RouteSubscription $routeSubscription)
    {
        $this->routeSubscription = $routeSubscription;
    }

    /**
     * @throws Exception
     */
    public function activate(): void
    {
        $subscription = $this->routeSubscription;

        if (!$subscription->isDraft() || !$subscription->isNegotiationRequested()) {
            throw new Exception('Invalid route subscription status transition');
        }

        $subscription->status = RouteSubscriptionStatusEnum::ACTIVE;
        $subscription->active_at = now();
        $subscription->save();

        $routeSchedule = $subscription->toSchoolSegment?->routeSchedule ?? $subscription->fromSchoolSegment->routeSchedule;

        RouteSubscriptionStatusActivated::dispatch(
            $subscription,
            $routeSchedule
        );
    }
    /**
     * @throws Exception
     */
    public function terminate(): void
    {
        $subscription = $this->routeSubscription;

        if (!$subscription->isActive()) {
            throw new Exception('Invalid route subscription status transition');
        }

        $subscription->status = RouteSubscriptionStatusEnum::TERMINATED;
        $subscription->ended_at = now();
        $subscription->save();

        $routeSchedule = $subscription->toSchoolSegment?->routeSchedule ?? $subscription->fromSchoolSegment->routeSchedule;

        RouteSubscriptionStatusTerminated::dispatch(
            $subscription,
            $routeSchedule
        );
    }
}
