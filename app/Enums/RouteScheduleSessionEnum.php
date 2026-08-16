<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RouteScheduleSessionEnum : string implements HasLabel
{
    case MORNING = 'morning';
    case AFTERNOON = 'afternoon';
    case EVENING = 'evening';

    public function getLabel(): string|Htmlable|null
    {
        return __('general.' . $this->value . '_session');
    }
}
