<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * The events overview, with search and filters.
     */
    public function index(): View
    {
        return view('events.index');
    }

    /**
     * One event: its goal, impact, details and participants.
     */
    public function show(): View
    {
        return view('events.show');
    }
}
