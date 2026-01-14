<?php

namespace App\Policies;

use App\Models\User;
use App\Models\DosenTask;

class DosenTaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'dosen';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DosenTask $dosenTask): bool
    {
        return $user->id === $dosenTask->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'dosen';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DosenTask $dosenTask): bool
    {
        return $user->id === $dosenTask->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DosenTask $dosenTask): bool
    {
        return $user->id === $dosenTask->user_id;
    }
}
