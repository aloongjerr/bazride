<?php

namespace App\Facades;

use App\BazrideCore;
use Illuminate\Support\Facades\Facade;

/**
 * @see \App\BazrideCore
 */
class Bazride extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BazrideCore::class;
    }
}
