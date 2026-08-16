<?php

namespace App\Enums;

use App\Traits\Enums\HasEnumLabel;
use Filament\Support\Contracts\HasLabel;

enum RouteSubscriptionTypeEnum: string implements HasLabel
{
    use HasEnumLabel;

    case TO_SCHOOL = 'to_school';
    case FROM_SCHOOL = 'from_school';
    case ROUND_TRIP = 'round_trip';
}
