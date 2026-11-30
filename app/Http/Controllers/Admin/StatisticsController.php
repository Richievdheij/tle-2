<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    /**
     * The impact and donations of the whole platform.
     */
    public function index(): View
    {
        return view('admin.statistics');
    }
}
