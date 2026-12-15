<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Published events that have not started yet, filtered by search term, tag and week.
     * Every filter counts the events it would show for the same search term.
     */
    public function index(Request $request): View
    {
        $search = $request->only('searchValue');
        $tags = $request->collect('tags')->intersect(['Collection Drive', 'Cleanup']);
        $isThisWeek = $request->boolean('thisWeek');

        $found = Event::with('tags')
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->when($request->filled('searchValue'), function (Builder $query) use ($request): void {
                $term = '%'.$request->string('searchValue').'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhere('location', 'like', $term);
                });
            })
            ->oldest('starts_at')
            ->get();

        $withTag = fn (string $name): Collection => $found->filter(fn (Event $event): bool => $event->tags->contains('name', $name));
        $thisWeek = $found->filter(fn (Event $event): bool => $event->starts_at->lte(now()->endOfWeek()));

        return view('events.index', [
            'events' => $found
                ->when($tags->isNotEmpty(), fn (Collection $events): Collection => $events->filter(fn (Event $event): bool => $event->tags->whereIn('name', $tags)->isNotEmpty()))
                ->when($isThisWeek, fn (Collection $events): Collection => $events->intersect($thisWeek)),
            'filters' => [
                ['label' => 'All', 'count' => $found->count(), 'href' => route('events.index', $search), 'active' => $tags->isEmpty() && ! $isThisWeek],
                ['label' => 'Collection Drive', 'count' => $withTag('Collection Drive')->count(), 'href' => route('events.index', [...$search, 'tags' => ['Collection Drive']]), 'active' => $tags->contains('Collection Drive')],
                ['label' => 'Cleanup', 'count' => $withTag('Cleanup')->count(), 'href' => route('events.index', [...$search, 'tags' => ['Cleanup']]), 'active' => $tags->contains('Cleanup')],
                ['label' => 'This week', 'count' => $thisWeek->count(), 'href' => route('events.index', [...$search, 'thisWeek' => 1]), 'active' => $isThisWeek],
            ],
            'tags' => $tags,
            'isThisWeek' => $isThisWeek,
        ]);
    }

    /**
     * The form a host fills in to submit an event for review.
     */
    public function create(): View
    {
        return view('events.create', ['tags' => Tag::query()->orderBy('name')->get()]);
    }

    /**
     * Saves the event in review, so support can approve it before it goes public.
     */
    public function store(StoreEventRequest $request): RedirectResponse
    {
        $event = Event::create([
            ...$request->safe()->only(['title', 'location', 'goal', 'impact', 'capacity']),
            'host_id' => $request->user()?->id,
            'starts_at' => $request->startsAt(),
            'ends_at' => $request->endsAt(),
            'image_path' => $request->coverImage()?->store('event_images', 'public'),
            'status' => 'review',
        ]);

        $event->tags()->attach($request->validated('tags', []));

        return to_route('host.events.submitted');
    }

    /**
     * One event; a 404 when it is not public and the viewer is not its host or support.
     */
    public function show(Request $request, Event $event): View
    {
        Gate::authorize('view', $event);

        $event->load(['host', 'tags', 'participants']);
        $email = $request->user()?->email;

        return view('events.show', [
            'event' => $event,
            'hasJoined' => $email !== null && $event->hasParticipant($email),
        ]);
    }
}
