<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function updateRole(User $user, User $target): bool
    {
        return $user->role === 'admin'
            && $user->id !== $target->id
            && in_array($target->role, ['support', 'supporter'], true);
    }
}
