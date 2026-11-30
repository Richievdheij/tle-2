<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class FaqController extends Controller
{
    /**
     * The frequently asked questions, grouped by topic.
     *
     * US-28 (#32).
     */
    public function index(): View
    {
        return view('faq.index');
    }
}
