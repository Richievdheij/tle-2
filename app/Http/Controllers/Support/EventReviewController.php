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
    public function index(): View
    {
        Gate::authorize('reviewAny', Event::class);

        return view('support.events.index', [
            'events' => Event::query()->where('status', 'review')->orderBy('starts_at')->get(),
        ]);
    }

    public function approve(Event $event): RedirectResponse
    {
        Gate::authorize('approve', $event);

        return $this->transition($event, 'accepted');
    }

    public function reject(Event $event): RedirectResponse
    {
        Gate::authorize('reject', $event);

        return $this->transition($event, 'rejected');
    }

    private function transition(Event $event, string $status): RedirectResponse
    {
        $updated = Event::query()->whereKey($event->id)->where('status', 'review')->update(['status' => $status]);
        abort_if($updated !== 1, 409, 'This event is no longer in review.');

        return to_route('support.events.index')->with('status', 'Event '.$status.'.');
    }
}
