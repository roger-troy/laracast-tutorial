<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class IdeaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Idea $idea): bool
    {


        //return $user->id == $idea->user_id;
        return $user->is($idea->user);
    }

    public function create(User $user): bool
    {


        //return $user->id == $idea->user_id;
        return $user->isAdmin();
    }


}
