<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RouteStatusEnum: int implements HasLabel, HasIcon, HasColor
{
    case ACTIVE = 1;
    case INACTIVE = 2;

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::INACTIVE => 'danger',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => 'mdi-check-circle-outline',
            self::INACTIVE => 'mdi-close-circle-outline',
        };
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => __('Active'),
            self::INACTIVE => __('Inactive'),
        };
    }

    public function getActionLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => __('Activate'),
            self::INACTIVE => __('Deactivate'),
        };
    }

    public function toggle(): RouteStatusEnum
    {
        return match ($this) {
            self::ACTIVE => self::INACTIVE,
            self::INACTIVE => self::ACTIVE,
        };
    }
}
