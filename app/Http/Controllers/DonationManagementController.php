<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Donations\DonationHistory;
use App\Support\Donations\DonationPdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DonationManagementController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:255']]);
        $search = $request->string('q')->squish()->toString();

        return view('donations.manage', [
            'search' => $search,
            'supporters' => User::donors($search)->paginate(15)->withQueryString(),
        ]);
    }

    public function show(User $supporter): View
    {
        abort_unless($supporter->subscriptions()->exists() || $supporter->donations()->exists(), 404);

        return view('donations.supporter', [
            'supporter' => $supporter,
            'plans' => $supporter->subscriptions()->where('frequency', 'monthly')->with('changes')->latest('id')->get(),
            'gifts' => new DonationHistory($supporter)->recorded()->with('event:id,title')->latest('id')->paginate(10, ['*'], 'gifts')->withQueryString(),
            'events' => $supporter->participations()->with('event:id,title,starts_at')->latest('id')->paginate(10, ['*'], 'events')->withQueryString(),
        ]);
    }

    public function receipt(User $supporter, int $receipt): Response
    {
        $gift = new DonationHistory($supporter)->recorded()->findOrFail($receipt);

        return DonationPdf::download($supporter, collect([$gift]), null);
    }
}
