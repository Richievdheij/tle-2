<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class DonationController extends Controller
{
    /**
     * The donation form, once or monthly.
     */
    public function create(): View
    {
        return view('donations.create');
    }

    /**
     * The confirmation after donating, with the receipt for a guest.
     */
    public function confirmation(): View
    {
        return view('donations.confirmation');
    }

    /**
     * The donations of the signed-in supporter, with their receipts.
     */
    public function index(): View
    {
        return view('donations.index');
    }
}
