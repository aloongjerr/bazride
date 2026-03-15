<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum LocationTypeEnum: string implements HasLabel
{
    case PICKUP_DROP = 'pickup_drop';
    case SCHOOL = 'school';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::PICKUP_DROP => __('Pickup / Drop location'),
            self::SCHOOL => __('School'),
        };
    }
}
