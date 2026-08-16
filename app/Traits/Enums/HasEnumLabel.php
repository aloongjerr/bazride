<?php

namespace App\Traits\Enums;

use Illuminate\Contracts\Support\Htmlable;

trait HasEnumLabel
{
    public function getLabel(): string|Htmlable|null
    {
        $caseName = str(static::class)->afterLast('\\')->value();

        return __("enums.{$caseName}.{$this->value}");
    }
}
