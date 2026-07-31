<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProcType;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProcTypePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProcType');
    }

    public function view(AuthUser $authUser, ProcType $procType): bool
    {
        return $authUser->can('View:ProcType');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProcType');
    }

    public function update(AuthUser $authUser, ProcType $procType): bool
    {
        return $authUser->can('Update:ProcType');
    }

    public function delete(AuthUser $authUser, ProcType $procType): bool
    {
        return $authUser->can('Delete:ProcType');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ProcType');
    }

    public function restore(AuthUser $authUser, ProcType $procType): bool
    {
        return $authUser->can('Restore:ProcType');
    }

    public function forceDelete(AuthUser $authUser, ProcType $procType): bool
    {
        return $authUser->can('ForceDelete:ProcType');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProcType');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProcType');
    }

    public function replicate(AuthUser $authUser, ProcType $procType): bool
    {
        return $authUser->can('Replicate:ProcType');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProcType');
    }

}