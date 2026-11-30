<?php

declare(strict_types=1);

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SupporterController extends Controller
{
    /**
     * The search for a supporter.
     *
     * US-21 (#25).
     */
    public function index(): View
    {
        return view('support.supporters.index');
    }

    /**
     * One supporter: their details, donations and events.
     *
     * US-21 (#25).
     */
    public function show(): View
    {
        return view('support.supporters.show');
    }
}
