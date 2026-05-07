<?php

namespace App\Policies;

use App\Models\Animal;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AnimalPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Animal $animal): bool
    {
        // Survey officers and admins can view any listing (even pending/rejected)
        if ($user && $user->isPrivileged()) {
            return true;
        }

        // Owners can view their own listings
        if ($user && $user->id === $animal->user_id) {
            return true;
        }

        // Otherwise, only approved listings can be viewed
        return $animal->status === 'approved';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Animal $animal): bool
    {
        // Admins can update any listing
        if ($user->isAdmin()) {
            return true;
        }

        // Owners can update their own listings
        return $user->id === $animal->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Animal $animal): bool
    {
        // Admins can delete any listing
        if ($user->isAdmin()) {
            return true;
        }

        // Owners can delete their own listings
        return $user->id === $animal->user_id;
    }
}
