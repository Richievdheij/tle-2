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
        $wrapUp->handle(
            $event,
            attributes: $request->attributesToSave(),
            recipients: $request->array('recipients'),
            cover: $request->integer('cover'),
            publish: $request->isPublishing(),
        );

        return to_route('host.events.wrap-up.edit', $event)
            ->with('status', $request->isPublishing() ? 'Your event is published.' : 'Your draft is saved.');
    }
}
