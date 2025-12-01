<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Asset;
use App\Models\User;

class AssetPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isDeveloper() || $user->isAdmin() || $user->isStandardUser();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Asset $asset): bool
    {
        // Developers and Admins can view all assets
        if ($user->isDeveloper() || $user->isAdmin()) {
            return true;
        }

        // Standard users can only view assets assigned to them
        return $user->isStandardUser() && $asset->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isDeveloper() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Asset $asset): bool
    {
        // Developers can update any asset
        if ($user->isDeveloper()) {
            return true;
        }

        // Admins can update any asset
        if ($user->isAdmin()) {
            return true;
        }

        // Standard users can only update assets assigned to them
        return $user->isStandardUser() && $asset->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Asset $asset): bool
    {
        return $user->isDeveloper() || $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Asset $asset): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Asset $asset): bool
    {
        return false;
    }
}
