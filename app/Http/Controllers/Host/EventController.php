<?php

declare(strict_types=1);

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * The form to create an event, which then waits for review.
     */
    public function create(): View
    {
        return view('host.events.create');
    }

    /**
     * The host's view of their event: its status, participants and donations.
     */
    public function show(): View
    {
        return view('host.events.show');
    }

    /**
     * The form to edit an event.
     */
    public function edit(): View
    {
        return view('host.events.edit');
    }
}
