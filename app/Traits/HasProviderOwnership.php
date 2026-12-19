<?php

namespace App\Traits;

use App\Models\Provider;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasProviderOwnership
{
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    #[Scope]
    protected function ownedByProvider(Builder $query, int $provider_id = null): void
    {
        if(is_null($provider_id)){
            /**
             * @var User $user
             */
            $user = Filament::auth()->user();

            $provider_id = $user?->provider?->getKey();
        }

        $query->where('provider_id', $provider_id);
    }
}
