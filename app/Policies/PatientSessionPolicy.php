<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PatientSession;
use Illuminate\Auth\Access\HandlesAuthorization;

class PatientSessionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PatientSession');
    }

    public function view(AuthUser $authUser, PatientSession $patientSession): bool
    {
        return $authUser->can('View:PatientSession');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PatientSession');
    }

    public function update(AuthUser $authUser, PatientSession $patientSession): bool
    {
        return $authUser->can('Update:PatientSession');
    }

    public function delete(AuthUser $authUser, PatientSession $patientSession): bool
    {
        return $authUser->can('Delete:PatientSession');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PatientSession');
    }

    public function restore(AuthUser $authUser, PatientSession $patientSession): bool
    {
        return $authUser->can('Restore:PatientSession');
    }

    public function forceDelete(AuthUser $authUser, PatientSession $patientSession): bool
    {
        return $authUser->can('ForceDelete:PatientSession');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PatientSession');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PatientSession');
    }

    public function replicate(AuthUser $authUser, PatientSession $patientSession): bool
    {
        return $authUser->can('Replicate:PatientSession');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PatientSession');
    }

}