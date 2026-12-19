<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleEnum;
use App\Models\User;
use App\Traits\Policy\HasProviderAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Route;
use Illuminate\Auth\Access\HandlesAuthorization;

class RoutePolicy
{
    use HandlesAuthorization, HasProviderAuthorization;

    /**
     * @param User $authUser
     * @return bool
     */
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Route');
    }

    public function view(AuthUser $authUser, Route $route): bool
    {
        return $this->authorizedProvider('View:Route', $authUser, $route);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Route');
    }

    public function update(AuthUser $authUser, Route $route): bool
    {
        return $this->authorizedProvider('Update:Route', $authUser, $route);
    }

    public function delete(AuthUser $authUser, Route $route): bool
    {
        return $this->authorizedProvider('Delete:Route', $authUser, $route);
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Route');
    }

}
