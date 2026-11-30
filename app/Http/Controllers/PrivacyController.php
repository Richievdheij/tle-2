<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class PrivacyController extends Controller
{
    /**
     * The privacy page: which data the platform stores and why.
     */
    public function index(): View
    {
        return view('privacy.index');
    }
}
