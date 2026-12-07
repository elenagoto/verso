<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create the model.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return $user->is($model) || $user->isAdmin();
    }

    /**
     * Determine whether the user can change the type of the model.
     */
    public function changeType(User $user, User $model): bool
    {
        return $user->isAdmin() && ! $user->is($model);
    }
}
