<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     *
     * The address comes from the mailed link and cannot be edited on the page,
     * so a link that lost it has nothing to show.
     */
    public function create(Request $request, string $token): View|RedirectResponse
    {
        $email = $request->query('email');

        if (! is_string($email) || Validator::make(['email' => $email], ['email' => ['required', 'email']])->fails()) {
            return $this->refuseLink();
        }

        return view('auth.reset-password', ['token' => $token, 'email' => $email]);
    }

    /**
     * Handle an incoming new password request.
     *
     * A new remember token goes with the new password: a "remember me" cookie
     * on a device the old password was used on must not outlive the reset.
     *
     * An unknown address and a wrong token get the same answer, so the form does
     * not tell who has an account.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'token'),
            function (User $user) use ($request): void {
                $user->forceFill([
                    'password' => Hash::make($request->string('password')->toString()),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return $this->refuseLink();
        }

        return to_route('login')->with('status', __($status));
    }

    /**
     * Send a visitor whose link is expired, used or damaged to the page for a new one.
     */
    private function refuseLink(): RedirectResponse
    {
        return to_route('password.request')->with('error', 'This reset link does not work any more. Request a new one below.');
    }
}
