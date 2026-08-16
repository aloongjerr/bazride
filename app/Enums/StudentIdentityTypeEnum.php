<?php

namespace App\Enums;

use App\Traits\Enums\HasEnumLabel;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum StudentIdentityTypeEnum:string implements HasLabel
{
    use HasEnumLabel;
    case IC = 'ic';
    case PASSPORT = 'passport';
}
