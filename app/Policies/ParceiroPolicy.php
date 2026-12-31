<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Parceiro;
use Illuminate\Auth\Access\HandlesAuthorization;

class ParceiroPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Parceiro');
    }

    public function view(AuthUser $authUser, Parceiro $parceiro): bool
    {
        return $authUser->can('View:Parceiro');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Parceiro');
    }

    public function update(AuthUser $authUser, Parceiro $parceiro): bool
    {
        return $authUser->can('Update:Parceiro');
    }

    public function delete(AuthUser $authUser, Parceiro $parceiro): bool
    {
        return $authUser->can('Delete:Parceiro');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Parceiro');
    }

    public function restore(AuthUser $authUser, Parceiro $parceiro): bool
    {
        return $authUser->can('Restore:Parceiro');
    }

    public function forceDelete(AuthUser $authUser, Parceiro $parceiro): bool
    {
        return $authUser->can('ForceDelete:Parceiro');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Parceiro');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Parceiro');
    }

    public function replicate(AuthUser $authUser, Parceiro $parceiro): bool
    {
        return $authUser->can('Replicate:Parceiro');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Parceiro');
    }

}