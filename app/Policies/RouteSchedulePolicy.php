<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\RouteSchedule;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class RouteSchedulePolicy
{
    use HandlesAuthorization;

    /**
     * @param User $authUser
     * @return bool
     */
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RouteSchedule');
    }

    public function view(AuthUser $authUser, RouteSchedule $route_schedule): bool
    {
        return $authUser->can('View:RouteSchedule');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RouteSchedule');
    }

    public function update(AuthUser $authUser, RouteSchedule $route_schedule): bool
    {
        return $authUser->can('Update:RouteSchedule');
    }

    public function delete(AuthUser $authUser, RouteSchedule $route_schedule): bool
    {
        return $authUser->can('Delete:RouteSchedule');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RouteSchedule');
    }

}
