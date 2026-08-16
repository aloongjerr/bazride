<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Route;
use Illuminate\Auth\Access\HandlesAuthorization;

class RoutePolicy
{
    use HandlesAuthorization;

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
        return $authUser->can('View:Route');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Route');
    }

    public function update(AuthUser $authUser, Route $route): bool
    {
        return $authUser->can('Update:Route');
    }

    public function delete(AuthUser $authUser, Route $route): bool
    {
        return $authUser->can('Delete:Route');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Route');
    }

}
