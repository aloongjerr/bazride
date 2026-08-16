<?php

namespace App\Enums;

use App\Traits\Enums\HasEnumLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StudentStatusEnum: string implements HasLabel, HasColor
{
    use HasEnumLabel;

    case ACTIVE = 'active';
    case SUSPENDED = 'suspended';
    case PENDING_VERIFICATION = 'pending_verification';

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::SUSPENDED => 'danger',
            self::PENDING_VERIFICATION => 'warning',
        };
    }
}
