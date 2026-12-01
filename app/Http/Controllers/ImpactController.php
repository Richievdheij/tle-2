<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class ImpactController extends Controller
{
    /**
     * What an event achieved, with the message of its host.
     */
    public function show(): View
    {
        return view('impact.show');
    }
}
