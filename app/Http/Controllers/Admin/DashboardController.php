<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * The home page of the admin area.
     */
    public function index(): View
    {
        return view('admin.dashboard');
    }
}
