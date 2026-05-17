<?php

namespace App\Policies;

use App\Models\Notes;
use App\Models\User;

class NotesPolicy
{
     /**
     * Determine whether the user can viewAny the model.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Notes $note): bool
    {
        return $user->id === $note->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Notes $note): bool
    {
        return $user->id === $note->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Notes $note): bool
    {
        return $user->id === $note->user_id;
    }
}
