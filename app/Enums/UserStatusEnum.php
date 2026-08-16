<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum UserStatusEnum: int implements HasLabel, HasColor, HasIcon
{
    case ACTIVE = 1;
    case SUSPENDED = 0;

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::SUSPENDED => 'danger',
        };
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => __('Active'),
            self::SUSPENDED => __('Suspended'),
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => Heroicon::OutlinedCheckCircle,
            self::SUSPENDED => Heroicon::OutlinedXCircle,
        };
    }
}
