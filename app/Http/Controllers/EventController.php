<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * The events overview, with search and filters.
     *
     * US-02 (#6).
     */
    public function index(): View
    {
        return view('events.index');
    }

    /**
     * The detail page of one event.
     *
     * US-03 (#7), US-04 (#8).
     */
    public function show(): View
    {
        return view('events.show');
    }

    /**
     * The form to create an event.
     *
     * US-07 (#11).
     */
    public function create(): View
    {
        return view('events.create');
    }

    /**
     * The form to edit an event.
     *
     * US-10 (#14).
     */
    public function edit(): View
    {
        return view('events.edit');
    }
}
