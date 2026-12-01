<?php

declare(strict_types=1);

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ResultController extends Controller
{
    /**
     * Ending an event: the results, and a message and photo for the participants.
     */
    public function create(): View
    {
        return view('host.results.create');
    }
}
