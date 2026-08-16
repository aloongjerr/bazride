<?php

namespace App\Enums;

use App\Traits\Enums\HasEnumLabel;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum LocationTypeEnum: string implements HasLabel
{
    use HasEnumLabel;
    case PICKUP_DROP = 'pickup_drop';
    case SCHOOL = 'school';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::PICKUP_DROP => __('enums.LocationTypeEnum.pickup_drop'),
            self::SCHOOL => __('enums.LocationTypeEnum.school'),
        };
    }
}
