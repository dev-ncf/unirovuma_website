<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\InstitucionalIdentidade;
use Illuminate\Auth\Access\HandlesAuthorization;

class InstitucionalIdentidadePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:InstitucionalIdentidade');
    }

    public function view(AuthUser $authUser, InstitucionalIdentidade $institucionalIdentidade): bool
    {
        return $authUser->can('View:InstitucionalIdentidade');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:InstitucionalIdentidade');
    }

    public function update(AuthUser $authUser, InstitucionalIdentidade $institucionalIdentidade): bool
    {
        return $authUser->can('Update:InstitucionalIdentidade');
    }

    public function delete(AuthUser $authUser, InstitucionalIdentidade $institucionalIdentidade): bool
    {
        return $authUser->can('Delete:InstitucionalIdentidade');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:InstitucionalIdentidade');
    }

    public function restore(AuthUser $authUser, InstitucionalIdentidade $institucionalIdentidade): bool
    {
        return $authUser->can('Restore:InstitucionalIdentidade');
    }

    public function forceDelete(AuthUser $authUser, InstitucionalIdentidade $institucionalIdentidade): bool
    {
        return $authUser->can('ForceDelete:InstitucionalIdentidade');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:InstitucionalIdentidade');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:InstitucionalIdentidade');
    }

    public function replicate(AuthUser $authUser, InstitucionalIdentidade $institucionalIdentidade): bool
    {
        return $authUser->can('Replicate:InstitucionalIdentidade');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:InstitucionalIdentidade');
    }

}