<?php

namespace App\Enums;

use App\Traits\Enums\HasEnumLabel;
use Filament\Support\Contracts\HasLabel;

enum RouteSubscriptionInitiatorEnum:string implements HasLabel
{
    use HasEnumLabel;
    case PROVIDER = 'provider';
    case GUARDIAN = 'guardian';
}
