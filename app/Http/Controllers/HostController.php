<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class HostController extends Controller
{
    /**
     * The host page of an event: its status, participants and revenue.
     *
     * US-09 (#13), US-15 (#19), US-16 (#20).
     */
    public function show(): View
    {
        return view('host.show');
    }

    /**
     * The form to end an event and fill in its results.
     *
     * US-11 (#15).
     */
    public function end(): View
    {
        return view('host.end');
    }

    /**
     * The page to email the closing message to every participant.
     *
     * US-12 (#16).
     */
    public function message(): View
    {
        return view('host.message');
    }
}
