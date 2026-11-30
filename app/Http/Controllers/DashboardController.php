<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * The dashboard of the signed-in supporter: their impact and their tree.
     */
    public function index(): View
    {
        return view('dashboard.index');
    }
}
