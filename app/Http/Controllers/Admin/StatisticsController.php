<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    /**
     * The statistics of all impact and donations.
     *
     * US-23 (#27).
     */
    public function index(): View
    {
        return view('admin.statistics.index');
    }
}
