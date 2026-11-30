<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * The contact page with its form.
     *
     * US-22 (#26).
     */
    public function create(): View
    {
        return view('contact.create');
    }
}
