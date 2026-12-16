<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Subscription;
use App\Models\User;

class SubscriptionPolicy
{
    public function manageAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'support'], true);
    }

    public function update(User $user, Subscription $subscription): bool
    {
        return $subscription->frequency === 'monthly'
            && ($user->id === $subscription->user_id || $this->manageAny($user));
    }
}
