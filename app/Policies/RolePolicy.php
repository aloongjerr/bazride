<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ViewAny:Role');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->hasPermissionTo('View:Role');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create:Role');
    }

    public function update(User $user, Role $role): bool
    {
        return $user->hasPermissionTo('Update:Role');
    }

    public function delete(User $user, Role $role): bool
    {
        return $user->hasPermissionTo('Delete:Role');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('DeleteAny:RoleEnum');
    }

}
