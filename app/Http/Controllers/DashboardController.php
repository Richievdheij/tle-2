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
                ->where('status', 'review')
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->orderByDesc('created_at')
                ->limit(3)
                ->get()
            : null;

        return view('dashboard', ['reviewEvents' => $reviewEvents]);
    }
}
