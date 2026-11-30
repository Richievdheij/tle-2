<?php

declare(strict_types=1);

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class QuestionController extends Controller
{
    /**
     * The questions sent through the contact form.
     *
     * US-31 (#35).
     */
    public function index(): View
    {
        return view('support.questions.index');
    }
}
