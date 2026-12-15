<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DonationRequest;
use App\Models\Donation;
use App\Models\User;
use App\Support\Donations\DonationHistory;
use App\Support\Donations\DonationPdf;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Throwable;

class DonationController extends Controller
{
    public function create(Request $request): View
    {
        $request->validate(['event' => ['sometimes', 'integer', 'min:1']]);

        return view('donations.create', [
            'event' => $request->has('event') ? Donation::campaign($request->integer('event')) : null,
        ]);
    }

    public function store(DonationRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $event = $request->filled('event_id') ? Donation::campaign($request->integer('event_id')) : null;
        $key = 'donation:'.$user->id.':'.$request->string('intent');

        if (! Cache::add($key, true, now()->addDay())) {
            return to_route('donations.index')->with('error', 'This form was already submitted. Check your history before trying again.');
        }

        try {
            $gift = $user->donations()->create([
                'amount' => $request->string('amount')->toString(),
                'event_id' => $event?->id,
                'is_anonymous' => false,
                'status' => 'simulated',
            ]);
        } catch (Throwable $exception) {
            Cache::forget($key);
            throw $exception;
        }

        return to_route('donations.index', ['year' => $gift->created_at?->year])
            ->with('status', 'Your €'.Donation::euros($gift->cents()).' demo donation is in your history. No money was charged.');
    }

    public function index(Request $request, #[CurrentUser] User $user): View
    {
        $request->validate(['year' => ['sometimes', 'integer', 'between:1000,9999']]);
        $history = new DonationHistory($user);
        $years = $history->years();
        $year = $request->integer('year', $years[0] ?? now()->year);
        $gifts = $history->year($year)->with('event:id,title')->paginate(10)->appends(['year' => $year]);

        return view('donations.index', [
            'years' => $years,
            'year' => $year,
            'gifts' => $gifts,
            'totals' => DonationHistory::totals($history->year($year)->get(['status', 'amount'])),
        ]);
    }

    public function statement(#[CurrentUser] User $user, int $year): Response
    {
        $entries = new DonationHistory($user)->year($year)->get();
        abort_if($entries->isEmpty(), 404);

        return DonationPdf::download($user, $entries, $year);
    }

    public function receipt(#[CurrentUser] User $user, int $receipt): Response
    {
        $gift = new DonationHistory($user)->recorded()->findOrFail($receipt);

        return DonationPdf::download($user, collect([$gift]), null);
    }
}
