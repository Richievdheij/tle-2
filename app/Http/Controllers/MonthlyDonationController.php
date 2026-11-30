<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class MonthlyDonationController extends Controller
{
    /**
     * The page to change, pause or stop the monthly donation.
     *
     * US-19 (#23).
     */
    public function edit(): View
    {
        return view('monthly-donations.edit');
    }
}
