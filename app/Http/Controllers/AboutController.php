<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * The about page: the organisation, its mission and how the platform works.
     */
    public function index(): View
    {
        return view('about.index');
    }
}
