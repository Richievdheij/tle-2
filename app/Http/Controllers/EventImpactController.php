<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ParticipantStatus;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Support\Events\EventFigures;
use App\Support\Events\ImpactReport;
use App\Support\Events\ShareMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventImpactController extends Controller
{
    /**
     * The public result of an event. Until the host publishes it, only a "results are on their way" message.
     */
    public function show(Event $event): View
    {
        Gate::authorize('view', $event);

        $result = $event->results?->published_at === null ? null : $event->results;
        $nextEvent = $event->nextEvent();

        return view('events.impact', [
            'event' => $event->load('host'),
            'result' => $result,
            'photos' => $result === null ? collect() : $event->photos,
            'figures' => $result === null ? null : EventFigures::for($event),
            'share' => $result === null ? null : ShareMessage::forImpact($event),
            'invitation' => ShareMessage::forInvitation($nextEvent),
            'named' => $result === null ? collect() : $event->participants->filter(fn (EventParticipant $participant): bool => $participant->show_name && $participant->status->tookPart()),
            'nextEvent' => $nextEvent,
            'isHostsNextEvent' => $nextEvent?->host_id === $event->host_id,
            'upcoming' => Event::query()->upcoming()
                ->whereKeyNot(array_filter([$event->id, $nextEvent?->id]))
                ->with('host')
                ->withCount(['participants as going' => fn ($query) => $query->whereIn('status', [ParticipantStatus::Registered, ParticipantStatus::Present])])
                ->limit(3)
                ->get(),
        ]);
    }

    /**
     * The impact report as a PDF, made anew for every download, so it always matches the page.
     */
    public function report(Event $event): StreamedResponse
    {
        Gate::authorize('view', $event);
        abort_if($event->results?->published_at === null, 404);

        $pdf = ImpactReport::pdf($event);

        return response()->streamDownload(function () use ($pdf): void {
            echo $pdf;
        }, ImpactReport::fileName($event), ['Content-Type' => 'application/pdf']);
    }
}
