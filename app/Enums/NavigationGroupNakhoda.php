<?php

namespace App\Enums;

use Illuminate\Contracts\Support\Htmlable;

enum NavigationGroupNakhoda: string
{
    case Providers = 'providers';

    public function getLabel(): string|Htmlable|null
    {
        return __("navigations.groups.nakhoda.{$this->value}");
    }
}
