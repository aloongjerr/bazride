<?php

namespace App\Traits;

use App\Models\Guardian;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasGuardianOwnership
{
    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }
}
