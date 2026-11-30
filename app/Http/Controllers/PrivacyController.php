<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class PrivacyController extends Controller
{
    /**
     * The privacy page: which data the platform stores and why.
     *
     * US-29 (#33).
     */
    public function index(): View
    {
        return view('privacy.index');
    }
}
