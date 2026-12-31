<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\UnidadeNoticia;
use Illuminate\Auth\Access\HandlesAuthorization;

class UnidadeNoticiaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:UnidadeNoticia');
    }

    public function view(AuthUser $authUser, UnidadeNoticia $unidadeNoticia): bool
    {
        return $authUser->can('View:UnidadeNoticia');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:UnidadeNoticia');
    }

    public function update(AuthUser $authUser, UnidadeNoticia $unidadeNoticia): bool
    {
        return $authUser->can('Update:UnidadeNoticia');
    }

    public function delete(AuthUser $authUser, UnidadeNoticia $unidadeNoticia): bool
    {
        return $authUser->can('Delete:UnidadeNoticia');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:UnidadeNoticia');
    }

    public function restore(AuthUser $authUser, UnidadeNoticia $unidadeNoticia): bool
    {
        return $authUser->can('Restore:UnidadeNoticia');
    }

    public function forceDelete(AuthUser $authUser, UnidadeNoticia $unidadeNoticia): bool
    {
        return $authUser->can('ForceDelete:UnidadeNoticia');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:UnidadeNoticia');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:UnidadeNoticia');
    }

    public function replicate(AuthUser $authUser, UnidadeNoticia $unidadeNoticia): bool
    {
        return $authUser->can('Replicate:UnidadeNoticia');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:UnidadeNoticia');
    }

}