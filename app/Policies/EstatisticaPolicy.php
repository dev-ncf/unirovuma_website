<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Estatistica;
use Illuminate\Auth\Access\HandlesAuthorization;

class EstatisticaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Estatistica');
    }

    public function view(AuthUser $authUser, Estatistica $estatistica): bool
    {
        return $authUser->can('View:Estatistica');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Estatistica');
    }

    public function update(AuthUser $authUser, Estatistica $estatistica): bool
    {
        return $authUser->can('Update:Estatistica');
    }

    public function delete(AuthUser $authUser, Estatistica $estatistica): bool
    {
        return $authUser->can('Delete:Estatistica');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Estatistica');
    }

    public function restore(AuthUser $authUser, Estatistica $estatistica): bool
    {
        return $authUser->can('Restore:Estatistica');
    }

    public function forceDelete(AuthUser $authUser, Estatistica $estatistica): bool
    {
        return $authUser->can('ForceDelete:Estatistica');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Estatistica');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Estatistica');
    }

    public function replicate(AuthUser $authUser, Estatistica $estatistica): bool
    {
        return $authUser->can('Replicate:Estatistica');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Estatistica');
    }

}