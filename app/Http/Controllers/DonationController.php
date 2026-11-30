<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class DonationController extends Controller
{
    /**
     * The donation form, once or monthly.
     *
     * US-17 (#21).
     */
    public function create(): View
    {
        return view('donations.create');
    }

    /**
     * The confirmation after donating, with the receipt for a guest.
     *
     * US-17 (#21), US-18 (#22).
     */
    public function confirmation(): View
    {
        return view('donations.confirmation');
    }

    /**
     * The signed-in supporter's donations and receipts.
     *
     * US-18 (#22).
     */
    public function index(): View
    {
        return view('donations.index');
    }
}
