<?php

namespace App\Enums;

use App\Traits\Enums\HasEnumLabel;
use Filament\Support\Contracts\HasLabel;

enum GenderEnum: string implements HasLabel
{
    use HasEnumLabel;
    case MALE = 'm';
    case FEMALE = 'f';
}
