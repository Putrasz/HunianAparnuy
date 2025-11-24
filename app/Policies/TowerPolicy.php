<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Tower;
use Illuminate\Auth\Access\HandlesAuthorization;

class TowerPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Tower');
    }

    public function view(AuthUser $authUser, Tower $tower): bool
    {
        return $authUser->can('View:Tower');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Tower');
    }

    public function update(AuthUser $authUser, Tower $tower): bool
    {
        return $authUser->can('Update:Tower');
    }

    public function delete(AuthUser $authUser, Tower $tower): bool
    {
        return $authUser->can('Delete:Tower');
    }

    public function restore(AuthUser $authUser, Tower $tower): bool
    {
        return $authUser->can('Restore:Tower');
    }

    public function forceDelete(AuthUser $authUser, Tower $tower): bool
    {
        return $authUser->can('ForceDelete:Tower');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Tower');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Tower');
    }

    public function replicate(AuthUser $authUser, Tower $tower): bool
    {
        return $authUser->can('Replicate:Tower');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Tower');
    }

}