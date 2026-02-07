<?php

namespace App\Policies;

use App\Models\Rfq;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RfqPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'procurement', 'project_manager', 'auditor', 'vendor']);
    }

    public function view(User $user, Rfq $rfq): bool
    {
        return $user->hasAnyRole(['super_admin', 'procurement', 'project_manager', 'auditor', 'vendor']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'procurement', 'project_manager']);
    }

    public function update(User $user, Rfq $rfq): bool
    {
        return $user->hasAnyRole(['super_admin', 'procurement']) || 
               ($user->hasRole('project_manager') && $rfq->created_by === $user->id);
    }

    public function delete(User $user, Rfq $rfq): bool
    {
        return $user->hasRole('super_admin') || 
               ($user->hasRole('procurement') && $rfq->status === 'draft');
    }
}
