<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * The homepage: who the organisation is, its goals and its impact.
     *
     * US-01 (#5).
     */
    public function index(): View
    {
        return view('home.index');
    }
}
