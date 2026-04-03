<?php

namespace App\Policies;

use App\Models\Aspiration;
use App\Models\User;

class AspirationPolicy
{
    /**
     * Determine if the user can view this aspiration.
     */
    public function view(User $user, Aspiration $aspiration): bool
    {
        // Admin can view all aspirations
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view their own aspirations
        return $user->id === $aspiration->user_id;
    }

    /**
     * Determine if the user can delete this aspiration.
     */
    public function delete(User $user, Aspiration $aspiration): bool
    {
        // Only the owner can delete their aspiration
        return $user->id === $aspiration->user_id;
    }
}
