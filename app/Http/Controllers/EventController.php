<?php

declare(strict_types=1);

namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;


class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $allowedFilters = [
            'tags' => ['Collection Drive', 'Cleanup'],
            'thisWeek' => 'This Week',
        ];

        // Tag-query made with help from claude

        $events = Event::with('tags')
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->when($request->filled('searchValue'), function ($q) use ($request) {
                $term = '%' . $request->input('searchValue') . '%';
                $q->where(function ($q) use ($term) {
                    $q->where('title', 'like', $term)
                        ->orWhere('location', 'like', $term);
                });
            })
            ->when($request->filled('tags'), function ($q) use ($request, $allowedFilters) {
                $selected = array_intersect((array) $request->input('tags'), $allowedFilters['tags']);
                $q->whereHas('tags', fn ($t) => $t->whereIn('name', $selected));
            })
            ->when($request->boolean('thisWeek'), function ($q) {
                $q->whereBetween('starts_at', [now()->startOfWeek(), now()->endOfWeek()]);
            })
            ->orderBy('starts_at', 'asc')
            ->get();

        return view('events.index', [
            'events' => $events,
            'filters' => $allowedFilters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $event = Event::with(['tags', 'participants'])
            ->findOrFail($id);

        return view('events.show', ['event' => $event]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


}


