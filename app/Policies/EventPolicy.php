<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    /**
     * Support and admins review the events hosts submit.
     */
    public function reviewAny(User $user): bool
    {
        return in_array($user->role, ['support', 'admin'], true);
    }

    /**
     * Everyone sees a published or ended event; the host and support also see it before that.
     */
    public function view(?User $user, Event $event): Response
    {
        $isPublic = in_array($event->status, ['published', 'ended'], true);
        $isHost = $user?->id === $event->host_id;

        return $isPublic || $isHost || ($user instanceof User && $this->reviewAny($user))
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    /**
     * Anyone, guest or supporter, signs up for a published event that has not started and still has room.
     */
    public function join(?User $user, Event $event): Response
    {
        if ($event->status !== 'published' && $event->status !== 'ended') {
            return Response::denyAsNotFound();
        }

        if ($event->isFull()) {
            return Response::deny('This event is full.');
        }

        return $event->isOpenForSignUp()
            ? Response::allow()
            : Response::deny('Sign-up for this event is closed.');
    }

    /**
     * The host updates their own event; an admin updates any event.
     */
    public function update(User $user, Event $event): bool
    {
        return $event->host_id === $user->id || $this->isAdmin($user);
    }

    public function approve(User $user, Event $event): Response
    {
        if (! $this->reviewAny($user)) {
            return Response::deny();
        }

        return $event->status === 'review'
            ? Response::allow()
            : Response::deny('This event is not in review.');
    }

    public function reject(User $user, Event $event): Response
    {
        return $this->approve($user, $event);
    }

    /**
     * An admin wraps up any event at any time; the host only their own, once it has started.
     */
    public function wrapUp(User $user, Event $event): Response
    {
        if ($this->isAdmin($user)) {
            return Response::allow();
        }

        if ($event->host_id !== $user->id) {
            return Response::deny('Only the host can wrap up this event.');
        }

        return $event->hasStarted()
            ? Response::allow()
            : Response::deny('You can end your event once it has started.');
    }

    private function isAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }
}
