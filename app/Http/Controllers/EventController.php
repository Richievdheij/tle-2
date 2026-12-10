<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Published events that have not started yet, filtered by search term, tag and week.
     */
    public function index(Request $request): View
    {
        $allowedFilters = [
            'tags' => ['Collection Drive', 'Cleanup'],
            'thisWeek' => 'This Week',
        ];

        // Tag-query made with help from claude
        $events = Event::with('tags')
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->when($request->filled('searchValue'), function (Builder $query) use ($request): void {
                $term = '%'.$request->string('searchValue').'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhere('location', 'like', $term);
                });
            })
            ->when($request->filled('tags'), function (Builder $query) use ($request, $allowedFilters): void {
                $selected = $request->collect('tags')->intersect($allowedFilters['tags'])->all();
                $query->whereHas('tags', fn (Builder $tags): Builder => $tags->whereIn('name', $selected));
            })
            ->when($request->boolean('thisWeek'), function (Builder $query): void {
                $query->whereBetween('starts_at', [now()->startOfWeek(), now()->endOfWeek()]);
            })
            ->oldest('starts_at')
            ->get();

        return view('events.index', [
            'events' => $events,
            'filters' => $allowedFilters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): void {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(): void {}

    /**
     * One event; a 404 when it is not public and the viewer is not its host or support.
     */
    public function show(Event $event): View
    {
        Gate::authorize('view', $event);

        $event->load(['tags', 'participants']);

        return view('events.show', ['event' => $event]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(): void {}

    /**
     * Update the specified resource in storage.
     */
    public function update(): void {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(): void {}
}
