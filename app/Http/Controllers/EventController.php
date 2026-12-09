<?php

declare(strict_types=1);

namespace App\Http\Controllers;
use App\Models\Event;
use App\Models\EventTag;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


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

        $tags = Tag::all();

        return view('events.create', compact('tags'));
    }

    public function store(Request $request)
    {
        request()->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'starts_at' => ['required'],
            'ends_at' => ['required'],
            'img_link' => ['required', 'image', 'max:2048'],
            'goal' => ['required', 'string'],
            'impact' => ['required', 'string'],
        ]);

        $starting_dateTime = new \DateTime($request->input('date') . ' ' . $request->input('starts_at'));
        $ending_dateTime = new \DateTime($request->input('date') . ' ' . $request->input('ends_at'));

        $event = new Event();
        $event->host_id = Auth::user()->id;
        $event->title = $request->input('title');
        $event->starts_at = $starting_dateTime;
        $event->ends_at = $ending_dateTime;
        $event->title = $request->input('title');
        $event->location = $request->input('location');
        $event->goal = $request->input('goal');
        $event->impact = $request->input('impact');
        $event->status = 1;    ## still need to decide what number means what.

        $nameOfFile = $request->file('img_link')->storePublicly('public/event_images', 'public');
        $event->image_path = $nameOfFile; //to store the link to the image in the DB

//        dd($event);

        $event->save();

//        dd($request->input('tags'));
        if ($request->input('tags') != null) {
            foreach ($request->input('tags') as $tag) {
                $event_tag = new EventTag();
                $event_tag->event_id = $event->id;
                $event_tag->tag_id = $tag;
                $event_tag->save();
            }
        }


        return view('events.varification-que');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return view('events.show', []);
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


