<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    /**
     * Only the host wraps up an event, and only once it has started.
     */
    public function wrapUp(User $user, Event $event): Response
    {
        if ($event->host_id !== $user->id) {
            return Response::deny('Only the host can wrap up this event.');
        }

        return $event->hasStarted()
            ? Response::allow()
            : Response::deny('You can end your event once it has started.');
    }
}
