<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Destination;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class DestinationPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Destination');
    }

    public function view(AuthUser $authUser, Destination $destination): bool
    {
        return $authUser->can('View:Destination');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Destination');
    }

    public function update(AuthUser $authUser, Destination $destination): bool
    {
        return $authUser->can('Update:Destination');
    }

    public function delete(AuthUser $authUser, Destination $destination): bool
    {
        return $authUser->can('Delete:Destination');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Destination');
    }

}
