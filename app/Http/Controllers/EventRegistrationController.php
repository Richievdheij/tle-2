<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class EventRegistrationController extends Controller
{
    /**
     * The form to sign up for an event, also for a guest.
     */
    public function create(): View
    {
        return view('event-registrations.create');
    }

    /**
     * The confirmation after signing up, with the details given.
     */
    public function confirmation(): View
    {
        return view('event-registrations.confirmation');
    }

    /**
     * Leaving an event, also for a guest through the link in the confirmation.
     */
    public function leave(): View
    {
        return view('event-registrations.leave');
    }
}
