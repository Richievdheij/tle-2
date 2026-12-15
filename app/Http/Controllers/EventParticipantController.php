<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\JoinEventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventParticipantController extends Controller
{
    /**
     * The sign-up form: what taking part involves, and name and email for a guest.
     */
    public function create(Event $event): View
    {
        return view('events.join', ['event' => $event->load(['host', 'participants'])]);
    }

    /**
     * Signs the visitor up, and shows the event again with their details as confirmation.
     */
    public function store(JoinEventRequest $request, Event $event): RedirectResponse
    {
        $participant = $event->signUp(
            name: $request->string('name')->toString(),
            email: $request->string('email')->toString(),
            showName: ! $request->boolean('anonymous'),
            user: $request->user(),
        );

        return to_route('events.show', $event)->with([
            'status' => "You're signed up as {$participant->name} ({$participant->email}). See you there!",
            'share_url' => route('events.show', $event),
        ]);
    }
}
