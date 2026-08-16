<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum NavigationGroupGuardian: string implements HasLabel
{
    case Subscriptions = 'subscriptions';

    public function getLabel(): string|Htmlable|null
    {
        return __("navigations.groups.guardian.{$this->value}");
    }
}
