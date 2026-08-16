<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum VehicleStatusEnum: string implements HasLabel, HasColor
{
    case ACTIVE = 'active';
    case UNAVAILABLE = 'unavailable';
    case MAINTENANCE = 'maintenance';

    //
    public function getLabel(): string|Htmlable|null
    {
        return __("models.vehicles.enums.status.{$this->value}");
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::UNAVAILABLE => 'danger',
            self::MAINTENANCE => 'warning',
        };
    }
}
