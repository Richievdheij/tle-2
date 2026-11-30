<?php

declare(strict_types=1);

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SupporterController extends Controller
{
    /**
     * Finding a supporter by name or email.
     */
    public function index(): View
    {
        return view('support.supporters.index');
    }

    /**
     * One supporter: their details, donations and events.
     */
    public function show(): View
    {
        return view('support.supporters.show');
    }
}
