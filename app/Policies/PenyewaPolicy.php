<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Penyewa;
use Illuminate\Auth\Access\HandlesAuthorization;

class PenyewaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Penyewa');
    }

    public function view(AuthUser $authUser, Penyewa $penyewa): bool
    {
        return $authUser->can('View:Penyewa');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Penyewa');
    }

    public function update(AuthUser $authUser, Penyewa $penyewa): bool
    {
        return $authUser->can('Update:Penyewa');
    }

    public function delete(AuthUser $authUser, Penyewa $penyewa): bool
    {
        return $authUser->can('Delete:Penyewa');
    }

    public function restore(AuthUser $authUser, Penyewa $penyewa): bool
    {
        return $authUser->can('Restore:Penyewa');
    }

    public function forceDelete(AuthUser $authUser, Penyewa $penyewa): bool
    {
        return $authUser->can('ForceDelete:Penyewa');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Penyewa');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Penyewa');
    }

    public function replicate(AuthUser $authUser, Penyewa $penyewa): bool
    {
        return $authUser->can('Replicate:Penyewa');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Penyewa');
    }

}