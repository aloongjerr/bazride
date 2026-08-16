<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum VehicleTypeEnum: string implements HasLabel, HasIcon
{
    case VAN = 'van';
    case SCHOOL_VAN = 'school_van';
    case BUS = 'bus';
    case MINI_BUS = 'mini_bus';

    public function getLabel(): string|Htmlable|null
    {
        return __("models.vehicles.enums.type.{$this->value}");
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::VAN, self::SCHOOL_VAN => 'mdi-van-passenger',
            self::BUS, self::MINI_BUS => 'mdi-bus-side',
        };
    }

}
