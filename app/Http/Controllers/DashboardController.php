<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * The supporter's dashboard: their impact and the tree.
     *
     * US-24 (#28), US-25 (#29).
     */
    public function index(): View
    {
        return view('dashboard.index');
    }
}
