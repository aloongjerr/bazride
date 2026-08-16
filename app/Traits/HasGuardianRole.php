<?php

namespace App\Traits;

use App\Models\Guardian;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait HasGuardianRole
{
    public function isGuardian(): bool
    {
        return $this->hasRole('guardian');
    }

    public function guardian() : HasOne
    {
        return $this->hasOne(Guardian::class)
            ->chaperone();
    }
}
