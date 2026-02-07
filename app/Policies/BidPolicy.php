<?php

namespace App\Policies;

use App\Models\Bid;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BidPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'procurement', 'project_manager', 'auditor', 'vendor']);
    }

    public function view(User $user, Bid $bid): bool
    {
        if ($user->hasRole('vendor')) {
            return $bid->vendor_id === $user->vendor_id; // Assuming User has vendor_id or related vendor
        }
        return $user->hasAnyRole(['super_admin', 'procurement', 'project_manager', 'auditor']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('vendor');
    }

    public function update(User $user, Bid $bid): bool
    {
        if ($user->hasRole('vendor')) {
            return $bid->vendor_id === $user->vendor_id && $bid->status === 'submitted';
        }
        return $user->hasAnyRole(['super_admin', 'procurement']);
    }

    public function delete(User $user, Bid $bid): bool
    {
        return $user->hasRole('super_admin');
    }

    public function award(User $user, Bid $bid): bool
    {
        return $user->hasAnyRole(['super_admin', 'procurement']);
    }
}
