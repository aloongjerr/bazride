<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ThirdPartyPayer extends Model
{

    public function payable_subscriptions(): MorphMany
    {
        return $this->morphMany(RouteSubscription::class, 'payable')
            ->chaperone();
    }
}
