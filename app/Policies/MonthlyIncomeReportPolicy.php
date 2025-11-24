<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MonthlyIncomeReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class MonthlyIncomeReportPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MonthlyIncomeReport');
    }

    public function view(AuthUser $authUser, MonthlyIncomeReport $monthlyIncomeReport): bool
    {
        return $authUser->can('View:MonthlyIncomeReport');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MonthlyIncomeReport');
    }

    public function update(AuthUser $authUser, MonthlyIncomeReport $monthlyIncomeReport): bool
    {
        return $authUser->can('Update:MonthlyIncomeReport');
    }

    public function delete(AuthUser $authUser, MonthlyIncomeReport $monthlyIncomeReport): bool
    {
        return $authUser->can('Delete:MonthlyIncomeReport');
    }

    public function restore(AuthUser $authUser, MonthlyIncomeReport $monthlyIncomeReport): bool
    {
        return $authUser->can('Restore:MonthlyIncomeReport');
    }

    public function forceDelete(AuthUser $authUser, MonthlyIncomeReport $monthlyIncomeReport): bool
    {
        return $authUser->can('ForceDelete:MonthlyIncomeReport');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MonthlyIncomeReport');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MonthlyIncomeReport');
    }

    public function replicate(AuthUser $authUser, MonthlyIncomeReport $monthlyIncomeReport): bool
    {
        return $authUser->can('Replicate:MonthlyIncomeReport');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MonthlyIncomeReport');
    }

}