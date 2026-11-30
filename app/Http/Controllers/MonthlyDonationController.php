<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class MonthlyDonationController extends Controller
{
    /**
     * Changing, pausing or stopping the monthly donation.
     */
    public function edit(): View
    {
        return view('monthly-donations.edit');
    }
}
