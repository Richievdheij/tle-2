<?php

declare(strict_types=1);

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EventReviewController extends Controller
{
    /**
     * The events waiting for review, the soonest first.
     */
    public function index(): View
    {
        Gate::authorize('reviewAny', Event::class);

        return view('support.events.index', [
            'events' => Event::query()->with('host')->awaitingReview()->get(),
        ]);
    }

    /**
     * Everything the host entered, with the approve and reject decision.
     */
    public function show(Event $event): View
    {
        Gate::authorize('reviewAny', Event::class);

        return view('support.events.show', ['event' => $event->load(['host', 'tags'])]);
    }

    public function approve(Event $event): RedirectResponse
    {
        Gate::authorize('approve', $event);

        return $this->transition($event, 'accepted', "{$event->title} is approved. The host can now publish it.");
    }

    public function reject(Event $event): RedirectResponse
    {
        Gate::authorize('reject', $event);

        return $this->transition($event, 'rejected', "{$event->title} is rejected.");
    }

    private function transition(Event $event, string $status, string $message): RedirectResponse
    {
        $updated = Event::query()->whereKey($event->id)->where('status', 'review')->update(['status' => $status]);
        abort_if($updated !== 1, 409, 'This event is no longer in review.');

        return to_route('support.events.index')->with('status', $message);
    }
}
