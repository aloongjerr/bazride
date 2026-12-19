<?php

namespace App\Traits\Policy;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as AuthUser;

trait HasGuardianAuthorization
{
    /**
     * @param string $ability
     * @param AuthUser|User $authUser
     * @param Student $model
     * @return bool
     */
    public function authorizedGuardian(string $ability, AuthUser|User $authUser, Model $model): bool
    {
        $isProvider = $authUser->isProvider();

        if ($isProvider) {
            return $authUser->guardian->getKey() === $model->guardian->getKey();
        }

        return $authUser->can($ability);
    }
}
