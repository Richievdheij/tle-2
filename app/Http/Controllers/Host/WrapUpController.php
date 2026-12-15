<?php

declare(strict_types=1);

namespace App\Http\Controllers\Host;

use App\Actions\WrapUpEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\WrapUpRequest;
use App\Models\Event;
use App\Models\EventResult;
use App\Support\Events\EventFigures;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WrapUpController extends Controller
{
    public function edit(Event $event): View
    {
        return view('host.wrap-up.edit', [
            'event' => $event->load(['host', 'photos', 'participants' => fn ($query) => $query->orderBy('name')]),
            'result' => $event->results ?? new EventResult,
            'figures' => EventFigures::for($event),
        ]);
    }

    public function update(WrapUpRequest $request, Event $event, WrapUpEvent $wrapUp): RedirectResponse
    {
        $isPublished = $event->results?->published_at !== null;
        $publish = $request->isPublishing() && ($request->isConfirmed() || $isPublished);

        $wrapUp->handle(
            $event,
            attributes: $request->attributesToSave(),
            recipients: $request->array('recipients'),
            cover: $request->integer('cover'),
            publish: $publish,
        );

        // Publishing ends the event: without JavaScript the host confirms it here, on the saved draft.
        if ($request->isPublishing() && ! $publish) {
            return to_route('host.events.wrap-up.edit', $event)
                ->with('confirm-publish', true)
                ->withFragment('confirm-publish');
        }

        if ($publish) {
            return to_route('events.impact', $event)->with([
                'status' => $isPublished ? 'Your changes are saved.' : 'Your event is published. This is what everyone sees now.',
                'share_url' => route('events.impact', $event),
            ]);
        }

        return to_route('host.events.wrap-up.edit', $event)->with('status', 'Your draft is saved.');
    }
}
