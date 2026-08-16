<?php

namespace App\Traits;

use App\Models\Provider;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait HasProviderRole
{
    public function isProvider(): bool
    {
        return $this->hasRole('provider');
    }

    public function provider() : HasOne
    {
        return $this->hasOne(Provider::class)
            ->chaperone();
    }
}
