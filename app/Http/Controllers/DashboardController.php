<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $reviewEvents = Gate::allows('reviewAny', Event::class)
            ? Event::query()
                ->awaitingReview()
                ->latest()
                ->limit(3)
                ->get()
            : null;

        return view('dashboard', ['reviewEvents' => $reviewEvents]);
    }
}
