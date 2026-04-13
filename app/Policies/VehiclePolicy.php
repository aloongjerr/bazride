<?php

namespace App\Policies;

use App\Models\Vehicle;
use Illuminate\Foundation\Auth\User as AuthUser;


class VehiclePolicy
{
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Vehicle');
    }

    public function view(AuthUser $authUser, Vehicle $vehicle): bool
    {
        return $authUser->can('View:Vehicle');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Vehicle');
    }

    public function update(AuthUser $authUser, Vehicle $vehicle): bool
    {
        return $authUser->can('Update:Vehicle');
    }

    public function delete(AuthUser $authUser, Vehicle $vehicle): bool
    {
        return $authUser->can('Delete:Vehicle');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Vehicle');
    }
}
