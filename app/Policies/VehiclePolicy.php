<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vehicle;
use App\Traits\Policy\HasProviderAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;


class VehiclePolicy
{
    use HasProviderAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Vehicle');
    }

    public function view(AuthUser $authUser, Vehicle $vehicle): bool
    {
        return $this->authorizedProvider('View:Vehicle', $authUser, $vehicle);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Vehicle');
    }

    public function update(AuthUser $authUser, Vehicle $vehicle): bool
    {
        return $this->authorizedProvider('Update:Vehicle', $authUser, $vehicle);
    }

    public function delete(AuthUser $authUser, Vehicle $vehicle): bool
    {
        return $this->authorizedProvider('Delete:Vehicle', $authUser, $vehicle);
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Vehicle');
    }
}
