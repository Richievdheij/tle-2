<?php

declare(strict_types=1);

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * The events waiting for review.
     *
     * US-08 (#12).
     */
    public function index(): View
    {
        return view('support.reviews.index');
    }

    /**
     * One event under review, to approve or reject.
     *
     * US-08 (#12).
     */
    public function show(): View
    {
        return view('support.reviews.show');
    }
}
