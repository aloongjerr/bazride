<?php

namespace App\Traits\Policy;

use App\Models\Route;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as AuthUser;

trait HasProviderAuthorization
{
    /**
     * @param string $ability
     * @param AuthUser|User $authUser
     * @param Route|Vehicle $model
     * @return bool
     */
    public function authorizedProvider(string $ability, AuthUser|User $authUser, Model $model): bool
    {
        $isProvider = $authUser->isProvider();

        if ($isProvider) {
            return $authUser->provider->getKey() === $model->provider->getKey();
        }

        return $authUser->can($ability);
    }
}
