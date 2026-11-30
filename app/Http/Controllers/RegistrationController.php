<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * The form to sign up for an event.
     *
     * US-05 (#9).
     */
    public function create(): View
    {
        return view('registrations.create');
    }

    /**
     * The confirmation after signing up for an event.
     *
     * US-05 (#9).
     */
    public function confirmation(): View
    {
        return view('registrations.confirmation');
    }

    /**
     * The page to leave an event, also reached by a guest through the link in the sign-up confirmation.
     *
     * US-06 (#10).
     */
    public function leave(): View
    {
        return view('registrations.leave');
    }
}
