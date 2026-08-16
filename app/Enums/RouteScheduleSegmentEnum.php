<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RouteScheduleSegmentEnum: string implements HasLabel
{
    case TO_SCHOOL = 'to_school';
    case FROM_SCHOOL = 'from_school';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::TO_SCHOOL => __('models.route_schedule_stops.segment.to_school'),
            self::FROM_SCHOOL => __('models.route_schedule_stops.segment.from_school'),
        };
    }
}
