<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Frontend\UserProfile;
use App\Models\User;

class UserProfilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * User hanya bisa melihat profil miliknya sendiri.
     */
    public function view(User $user, UserProfile $userProfile): bool
    {
        return $user->id === $userProfile->user_id;
    }

    /**
     * Hanya user yang belum punya profil boleh buat.
     */
    public function create(User $user): bool
    {
        return $user->profile === null;
    }

    /**
     * User hanya bisa mengupdate profilnya sendiri.
     */
    public function update(User $user, UserProfile $userProfile): bool
    {
        return $user->id === $userProfile->user_id;
    }

    /**
     * Hanya boleh hapus profil milik sendiri.
     */
    public function delete(User $user, UserProfile $userProfile): bool
    {
        return $user->id === $userProfile->user_id;
    }

    /**
     * Tidak ada fitur restore.
     */
    public function restore(User $user, UserProfile $userProfile): bool
    {
        return false;
    }

    /**
     * Tidak ada force delete.
     */
    public function forceDelete(User $user, UserProfile $userProfile): bool
    {
        return false;
    }
}
