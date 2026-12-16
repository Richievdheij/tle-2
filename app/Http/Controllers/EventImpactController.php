<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ParticipantStatus;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Support\Events\EventFigures;
use App\Support\Events\ShareMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EventImpactController extends Controller
{
    /**
     * The public result of an event. Until the host publishes it, only a "results are on their way" message.
     * The next event is the host's own, or else the soonest one of anybody.
     */
    public function show(Event $event): View
    {
        Gate::authorize('view', $event);

        $result = $event->results?->published_at === null ? null : $event->results;
        $hostsNextEvent = Event::query()->upcoming()->whereBelongsTo($event->host, 'host')->whereKeyNot($event->id)->first();
        $nextEvent = $hostsNextEvent ?? Event::query()->upcoming()->whereKeyNot($event->id)->first();

        return view('events.impact', [
            'event' => $event->load('host'),
            'result' => $result,
            'photos' => $result === null ? collect() : $event->photos,
            'figures' => $result === null ? null : EventFigures::for($event),
            'share' => $result === null ? null : ShareMessage::forImpact($event),
            'invitation' => ShareMessage::forInvitation($nextEvent),
            'named' => $result === null ? collect() : $event->participants->filter(fn (EventParticipant $participant): bool => $participant->show_name && $participant->status->tookPart()),
            'nextEvent' => $nextEvent,
            'isHostsNextEvent' => $hostsNextEvent !== null,
            'upcoming' => Event::query()->upcoming()
                ->whereKeyNot(array_filter([$event->id, $nextEvent?->id]))
                ->with('host')
                ->withCount(['participants as going' => fn ($query) => $query->whereIn('status', [ParticipantStatus::Registered, ParticipantStatus::Present])])
                ->limit(3)
                ->get(),
        ]);
    }

    /**
     * The impact report as a PDF. An empty page for now; US-14 fills it in.
     */
    public function report(Event $event): BinaryFileResponse
    {
        abort_if($event->results?->published_at === null, 404);

        return response()->file(resource_path('reports/impact-report.pdf'), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="impact-'.Str::slug($event->title).'.pdf"',
        ]);
    }
}
