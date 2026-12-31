<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\EventoCategoria;
use Illuminate\Auth\Access\HandlesAuthorization;

class EventoCategoriaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:EventoCategoria');
    }

    public function view(AuthUser $authUser, EventoCategoria $eventoCategoria): bool
    {
        return $authUser->can('View:EventoCategoria');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:EventoCategoria');
    }

    public function update(AuthUser $authUser, EventoCategoria $eventoCategoria): bool
    {
        return $authUser->can('Update:EventoCategoria');
    }

    public function delete(AuthUser $authUser, EventoCategoria $eventoCategoria): bool
    {
        return $authUser->can('Delete:EventoCategoria');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:EventoCategoria');
    }

    public function restore(AuthUser $authUser, EventoCategoria $eventoCategoria): bool
    {
        return $authUser->can('Restore:EventoCategoria');
    }

    public function forceDelete(AuthUser $authUser, EventoCategoria $eventoCategoria): bool
    {
        return $authUser->can('ForceDelete:EventoCategoria');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:EventoCategoria');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:EventoCategoria');
    }

    public function replicate(AuthUser $authUser, EventoCategoria $eventoCategoria): bool
    {
        return $authUser->can('Replicate:EventoCategoria');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:EventoCategoria');
    }

}