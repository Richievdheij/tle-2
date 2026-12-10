<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ParticipantStatus;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * The events you host and the events you joined.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return view('dashboard', [
            'user' => $user,
            'hostedEvents' => Event::query()->with('participants')->whereBelongsTo($user, 'host')->latest('starts_at')->get(),
            'joinedEvents' => Event::query()
                ->with('host')
                ->whereHas('participants', fn (Builder $participants): Builder => $participants
                    ->whereIn('status', [ParticipantStatus::Registered, ParticipantStatus::Present])
                    ->where(fn (Builder $query): Builder => $query->where('user_id', $user->id)->orWhere('email', $user->email)))
                ->latest('starts_at')
                ->get(),
        ]);
    }
}
