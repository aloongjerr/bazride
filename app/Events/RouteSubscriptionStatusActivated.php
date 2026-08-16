<?php

namespace App\Events;

use App\Models\RouteSchedule;
use App\Models\RouteScheduleSegment;
use App\Models\RouteSubscription;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * @property RouteSubscription $routeSubscription
 * @property ?RouteSchedule $routeSchedule
 */
class RouteSubscriptionStatusActivated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public RouteSubscription $routeSubscription,
        public RouteSchedule $routeSchedule,
    )
    {
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
//            new PrivateChannel('channel-name'),
        ];
    }
}
