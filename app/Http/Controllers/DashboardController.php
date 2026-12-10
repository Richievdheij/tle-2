<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $reviewEvents = Gate::allows('reviewAny', Event::class)
            ? Event::query()
                ->awaitingReview()
                ->latest()
                ->limit(3)
                ->get()
            : null;

        return view('dashboard', [
            'reviewEvents' => $reviewEvents,
            'hostedEvents' => Event::query()->with('participants')->where('host_id', $request->user()?->id)->latest('starts_at')->get(),
        ]);
    }
}
