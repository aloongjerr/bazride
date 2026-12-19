<?php

declare(strict_types=1);

namespace App\Policies;

use App\Traits\Policy\HasGuardianAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Student;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentPolicy
{
    use HandlesAuthorization, HasGuardianAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Student');
    }

    public function view(AuthUser $authUser, Student $student): bool
    {
        return $this->authorizedGuardian('View:Student', $authUser, $student);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Student');
    }

    public function update(AuthUser $authUser, Student $student): bool
    {
        return $this->authorizedGuardian('Update:Student', $authUser, $student);
    }

    public function delete(AuthUser $authUser, Student $student): bool
    {
        return $this->authorizedGuardian('Delete:Student', $authUser, $student);
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Student');
    }

}
