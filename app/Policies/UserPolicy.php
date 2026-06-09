<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the authenticated user can view the customer's profile.
     */
    public function view(User $user, User $customer): bool
    {
        return $user->isAdmin();
    }
}
