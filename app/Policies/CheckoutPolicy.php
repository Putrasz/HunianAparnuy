<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Checkout;
use Illuminate\Auth\Access\HandlesAuthorization;

class CheckoutPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Checkout');
    }

    public function view(AuthUser $authUser, Checkout $checkout): bool
    {
        return $authUser->can('View:Checkout');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Checkout');
    }

    public function update(AuthUser $authUser, Checkout $checkout): bool
    {
        return $authUser->can('Update:Checkout');
    }

    public function delete(AuthUser $authUser, Checkout $checkout): bool
    {
        return $authUser->can('Delete:Checkout');
    }

    public function restore(AuthUser $authUser, Checkout $checkout): bool
    {
        return $authUser->can('Restore:Checkout');
    }

    public function forceDelete(AuthUser $authUser, Checkout $checkout): bool
    {
        return $authUser->can('ForceDelete:Checkout');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Checkout');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Checkout');
    }

    public function replicate(AuthUser $authUser, Checkout $checkout): bool
    {
        return $authUser->can('Replicate:Checkout');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Checkout');
    }

}