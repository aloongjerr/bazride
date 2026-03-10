<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\LegalDocument;
use Illuminate\Auth\Access\HandlesAuthorization;

class LegalDocumentPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LegalDocument');
    }

    public function view(AuthUser $authUser, LegalDocument $legalDocument): bool
    {
        return $authUser->can('View:LegalDocument');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LegalDocument');
    }

    public function update(AuthUser $authUser, LegalDocument $legalDocument): bool
    {
        return $authUser->can('Update:LegalDocument');
    }

    public function delete(AuthUser $authUser, LegalDocument $legalDocument): bool
    {
        return $authUser->can('Delete:LegalDocument');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LegalDocument');
    }

}
