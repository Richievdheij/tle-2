<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class ImpactController extends Controller
{
    /**
     * The public impact page of an event.
     *
     * US-13 (#17).
     */
    public function show(): View
    {
        return view('impact.show');
    }
}
