<?php

namespace App\Enums;

use Filament\Navigation\NavigationGroup;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum NavigationGroupProvider: string implements HasLabel
{
    case Operations = 'operations';

    public function getLabel(): string|Htmlable|null
    {
        return __("navigations.groups.provider.{$this->value}");
    }
}
