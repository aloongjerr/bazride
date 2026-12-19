<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RouteSubscription;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\HandlesAuthorization;

class RouteSubscriptionPolicy
{
    use HandlesAuthorization;

    protected function getGuard(): ?string
    {
        return Filament::getCurrentPanel()?->getAuthGuard();
    }

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RouteSubscription', $this->getGuard());
    }

    public function view(AuthUser $authUser, RouteSubscription $routeSubscription): bool
    {
        return $authUser->can('View:RouteSubscription', $this->getGuard());
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RouteSubscription', $this->getGuard());
    }

    public function update(AuthUser $authUser, RouteSubscription $routeSubscription): bool
    {
        return $authUser->can('Update:RouteSubscription', $this->getGuard());
    }

    public function delete(AuthUser $authUser, RouteSubscription $routeSubscription): bool
    {
        return $authUser->can('Delete:RouteSubscription', $this->getGuard());
    }

    public function restore(AuthUser $authUser, RouteSubscription $routeSubscription): bool
    {
        return $authUser->can('Restore:RouteSubscription', $this->getGuard());
    }

    public function forceDelete(AuthUser $authUser, RouteSubscription $routeSubscription): bool
    {
        return $authUser->can('ForceDelete:RouteSubscription', $this->getGuard());
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RouteSubscription', $this->getGuard());
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RouteSubscription', $this->getGuard());
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RouteSubscription', $this->getGuard());
    }

    public function replicate(AuthUser $authUser, RouteSubscription $routeSubscription): bool
    {
        return $authUser->can('Replicate:RouteSubscription', $this->getGuard());
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RouteSubscription', $this->getGuard());
    }

}
