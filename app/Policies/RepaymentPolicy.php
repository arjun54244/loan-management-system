<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class RepaymentPolicy
{
    /**
     * Determine whether the user can view repayments of a specific loan.
     */
    public function viewAny(User $user, Loan $loan): bool
    {
        return $user->isAdmin() || $user->id === $loan->user_id;
    }

    /**
     * Determine whether the user can create repayments for a specific loan.
     */
    public function create(User $user, Loan $loan): bool
    {
        return $user->isCustomer() && $user->id === $loan->user_id && $loan->status === 'approved';
    }
}
