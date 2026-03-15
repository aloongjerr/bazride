<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RateTypeEnum : string implements HasLabel
{
    case ONE_WAY = 'one_way';
    case ROUND_TRIP = 'round_trip';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ONE_WAY => __('models.routes.form.one_way'),
            self::ROUND_TRIP => __('models.routes.form.round_trip'),
        };
    }
}
