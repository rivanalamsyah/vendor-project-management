<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class ContractPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        try {
            return $user->hasPermissionTo('view contracts');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Contract $contract): bool
    {
        try {
            if ($user->hasPermissionTo('view contracts')) {
                return true;
            }
        } catch (PermissionDoesNotExist $e) {
            // fall through
        }

        // Project managers can view contracts for their projects
        if ($user->hasRole('project_manager') && $contract->project_manager_id === $user->id) {
            return true;
        }

        // Vendors can view their own contracts
        if ($user->hasRole('vendor') && $contract->vendor_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        try {
            return $user->hasPermissionTo('create contracts');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Contract $contract): bool
    {
        try {
            if ($user->hasPermissionTo('edit contracts')) {
                return true;
            }
        } catch (PermissionDoesNotExist $e) {
            // fall through
        }

        // Vendors can update their own draft contracts
        if ($user->hasRole('vendor') && $contract->vendor_id === $user->id && $contract->status === 'draft') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Contract $contract): bool
    {
        // Only admins can delete contracts
        try {
            return $user->hasRole('admin') && $user->hasPermissionTo('delete contracts');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Contract $contract): bool
    {
        try {
            return $user->hasRole('admin') && $user->hasPermissionTo('delete contracts');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Contract $contract): bool
    {
        try {
            return $user->hasRole('admin') && $user->hasPermissionTo('delete contracts');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can approve contracts.
     */
    public function approve(User $user, Contract $contract): bool
    {
        try {
            return $user->hasPermissionTo('approve contracts');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }
}
