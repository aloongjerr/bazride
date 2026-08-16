<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum RouteScheduleStatusEnum : string implements HasLabel, HasIcon, HasColor
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case ARCHIVED = 'archived';

    public function getLabel(): string|Htmlable|null
    {
        return __('general.' . $this->value);
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::INACTIVE => 'danger',
            self::ARCHIVED => 'gray',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => 'mdi-check-circle-outline',
            self::INACTIVE => 'mdi-close-circle-outline',
            self::ARCHIVED => 'mdi-archive',
        };
    }

    public function getActionLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::ACTIVE => __('Activate'),
            self::INACTIVE => __('Deactivate'),
            self::ARCHIVED => __('Archive'),
        };
    }

    public function toggle(bool $shouldArchive = false): self
    {
        return match ($this) {
            self::ACTIVE  => $shouldArchive ? self::ARCHIVED : self::INACTIVE,
            self::INACTIVE,self::ARCHIVED => self::ACTIVE,
        };
    }
}
