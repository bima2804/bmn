<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bmn;

class BmnPolicy
{
    public function view(User $user, Bmn $bmn)
    {
        return $user->id === $bmn->created_by || $user->isAdmin();
    }

    public function create(User $user)
    {
        return $user->isOperator() || $user->isAdmin();
    }

    public function update(User $user, Bmn $bmn)
    {
        return $user->id === $bmn->created_by || $user->isAdmin();
    }

    public function delete(User $user, Bmn $bmn)
    {
        return $user->isAdmin();
    }
}