<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum LocaleEnum: string implements HasLabel
{
    case EN = 'en';
    case MS = 'ms';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::EN => 'English',
            self::MS => 'Bahasa Malaysia',
        };
    }

    public function getFlagCode(): string|Htmlable|null
    {
        return match ($this) {
            self::EN => 'gb',
            self::MS => 'my',
        };
    }
}
