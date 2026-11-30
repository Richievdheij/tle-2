<?php

declare(strict_types=1);

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class QuestionController extends Controller
{
    /**
     * The questions sent through the contact form, newest first.
     */
    public function index(): View
    {
        return view('support.questions.index');
    }

    /**
     * One question from the contact form.
     */
    public function show(): View
    {
        return view('support.questions.show');
    }
}
