<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        try {
            return $user->hasPermissionTo('view projects');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project $project): bool
    {
        try {
            if ($user->hasPermissionTo('view projects')) {
                return true;
            }
        } catch (PermissionDoesNotExist $e) {
            // fall through
        }

        // Project managers can view their own projects
        if ($user->hasRole('project_manager') && $project->project_manager_id === $user->id) {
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
            return $user->hasPermissionTo('create projects');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project): bool
    {
        try {
            if ($user->hasPermissionTo('edit projects')) {
                return true;
            }
        } catch (PermissionDoesNotExist $e) {
            // fall through
        }

        // Project managers can update their own projects
        if ($user->hasRole('project_manager') && $project->project_manager_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        // Only admins can delete projects
        try {
            return $user->hasRole('admin') && $user->hasPermissionTo('delete projects');
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('delete projects');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('delete projects');
    }
}
