<?php

namespace App\Policies;

use App\Models\Umkm;
use App\Models\User;

class UmkmPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Umkm $umkm): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isUmkmOwner() && !$user->umkm);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Umkm $umkm): bool
    {
        return $user->isAdmin() || ($user->isUmkmOwner() && $user->id === $umkm->user_id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Umkm $umkm): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Umkm $umkm): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Umkm $umkm): bool
    {
        return $user->isAdmin();
    }
}
