<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class InvoicePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        try {
            return $user->hasPermissionTo('view invoices');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Invoice $invoice): bool
    {
        // Users can view invoices they're involved with or have permission
        try {
            if ($user->hasPermissionTo('view invoices')) {
                return true;
            }
        } catch (PermissionDoesNotExist $e) {
            // permission missing - fall through to role checks
        }

        // Project managers can view invoices for their projects
        if ($user->hasRole('project_manager') && $invoice->project->project_manager_id === $user->id) {
            return true;
        }

        // Vendors can view their own invoices
        if ($user->hasRole('vendor') && $invoice->vendor_id === $user->id) {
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
            return $user->hasPermissionTo('create invoices');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Invoice $invoice): bool
    {
        // Check if invoice is already paid
        if ($invoice->paid_at) {
            // Only admins can modify paid invoices
            try {
                return $user->hasRole('admin') && $user->hasPermissionTo('edit invoices');
            } catch (PermissionDoesNotExist $e) {
                return false;
            }
        }

        try {
            if ($user->hasPermissionTo('edit invoices')) {
                return true;
            }
        } catch (PermissionDoesNotExist $e) {
            // fall through
        }

        // Vendors can update their own draft invoices
        if ($user->hasRole('vendor') && $invoice->vendor_id === $user->id && $invoice->status === Invoice::STATUS_DRAFT) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        // Only admins can delete invoices, and only if not paid
        try {
            return $user->hasRole('admin') && !$invoice->paid_at && $user->hasPermissionTo('delete invoices');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('delete invoices');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('delete invoices');
    }

    /**
     * Determine whether the user can approve invoices.
     */
    public function approve(User $user, Invoice $invoice): bool
    {
        try {
            return $user->hasPermissionTo('approve invoices');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can process payments.
     */
    public function processPayment(User $user, Invoice $invoice): bool
    {
        try {
            return $user->hasPermissionTo('process payments');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can view payment receipts.
     */
    public function viewReceipt(User $user, Invoice $invoice): bool
    {
        try {
            return $this->view($user, $invoice) && $user->hasPermissionTo('view receipts');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can dispute invoices.
     */
    public function dispute(User $user, Invoice $invoice): bool
    {
        // Vendors can dispute their own invoices
        if ($user->hasRole('vendor') && $invoice->vendor_id === $user->id) {
            return true;
        }

        // Project managers can dispute invoices for their projects
        if ($user->hasRole('project_manager') && $invoice->project->project_manager_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can resolve invoice disputes.
     */
    public function resolveDispute(User $user, Invoice $invoice): bool
    {
        try {
            return $user->hasRole('admin') && $user->hasPermissionTo('resolve disputes');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }
}
