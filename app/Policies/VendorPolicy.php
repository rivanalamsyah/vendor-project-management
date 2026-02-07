<?php

namespace App\Policies;

use App\Models\Vendor;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class VendorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        try {
            return $user->hasPermissionTo('view vendors');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Vendor $vendor): bool
    {
        return $user->hasPermissionTo('view vendors');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create vendors');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Vendor $vendor): bool
    {
        // Check if vendor is suspended/blacklisted
        if (in_array($vendor->status, [Vendor::STATUS_SUSPENDED, Vendor::STATUS_BLACKLISTED])) {
            // Only admins can update suspended/blacklisted vendors
            return $user->hasRole('admin') && $user->hasPermissionTo('edit vendors');
        }

        return $user->hasPermissionTo('edit vendors');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Vendor $vendor): bool
    {
        // Only admins can delete vendors
        return $user->hasRole('admin') && $user->hasPermissionTo('delete vendors');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Vendor $vendor): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('delete vendors');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Vendor $vendor): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('delete vendors');
    }

    /**
     * Determine whether the user can evaluate vendors.
     */
    public function evaluate(User $user, Vendor $vendor): bool
    {
        return $user->hasPermissionTo('evaluate vendors');
    }

    /**
     * Determine whether the user can view vendor documents.
     */
    public function viewDocuments(User $user, Vendor $vendor): bool
    {
        return $this->view($user, $vendor) && $user->hasPermissionTo('view vendor documents');
    }

    /**
     * Determine whether the user can upload vendor documents.
     */
    public function uploadDocuments(User $user, Vendor $vendor): bool
    {
        return $this->update($user, $vendor) && $user->hasPermissionTo('upload vendor documents');
    }

    /**
     * Determine whether the user can approve vendor documents.
     */
    public function approveDocuments(User $user, Vendor $vendor): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('approve vendor documents');
    }

    /**
     * Determine whether the user can suspend/blacklist vendors.
     */
    public function suspend(User $user, Vendor $vendor): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('suspend vendors');
    }
}
