<?php

namespace App\Enums;

use BackedEnum;
use Exception;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum ProviderType: string implements HasLabel, HasIcon
{
    case INDIVIDUAL = 'individual';
    case ORGANISATION = 'organisation';

    public function getLabel(): string
    {
        return match ($this) {
            self::INDIVIDUAL => 'Individual',
            self::ORGANISATION => 'Organisation',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::INDIVIDUAL => Heroicon::OutlinedUserCircle,
            self::ORGANISATION => Heroicon::OutlinedBuildingOffice,
        };
    }
}
