<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum VehicleTypeEnum: string implements HasLabel
{
    case VAN = 'van';
    case SCHOOL_VAN = 'school_van';
    case BUS = 'bus';
    case MINI_BUS = 'mini_bus';

    public function getLabel(): string|Htmlable|null
    {
        return __("models.vehicles.enums.type.{$this->value}");
    }
}
