<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

use function Illuminate\Support\defer;

use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * The answer is the same for every address, so the form cannot be used to
     * find out who has an account. The mail goes out after the response: waiting
     * for the mail server would give a known address away by its slower answer.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $credentials = $request->only('email');

        defer(fn () => Password::sendResetLink($credentials));

        return back()->with('status', 'If this address has an account, a reset link is on its way. No email after a few minutes? Check your spam folder.');
    }
}
