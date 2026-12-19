<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Agency $agency
 */
class Role extends \Spatie\Permission\Models\Role
{

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'team_id');
    }
}
