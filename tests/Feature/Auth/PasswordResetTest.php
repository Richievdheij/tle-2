<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('renders the reset password link screen', function (): void {
    get('/forgot-password')->assertOk()->assertSeeHtml(route('password.email'));
});

it('sends a reset link to a known address', function (): void {
    Notification::fake();
    $user = User::factory()->create();

    $response = post('/forgot-password', ['email' => $user->email]);

    $response->assertSessionHasNoErrors()->assertSessionHas('status');
    Notification::assertSentTo($user, ResetPassword::class);
});

it('answers the same whether or not the address has an account', function (): void {
    Notification::fake();
    $user = User::factory()->create();

    foreach ([$user->email, $user->email, 'nobody@example.com'] as $email) {
        post('/forgot-password', ['email' => $email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'If this address has an account, a reset link is on its way. No email after a few minutes? Check your spam folder.');
    }

    Notification::assertSentTimes(ResetPassword::class, 1);
});

it('answers the same when the mail server fails', function (): void {
    Exceptions::fake();
    Password::shouldReceive('sendResetLink')->once()->andThrow(new RuntimeException('The mail server is down.'));

    post('/forgot-password', ['email' => 'ada@example.com'])->assertRedirect()->assertSessionHas('status');

    Exceptions::assertReported(RuntimeException::class);
});

it('limits reset links per address, whoever asks', function (): void {
    Notification::fake();

    foreach (range(1, 5) as $visitor) {
        $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$visitor}"])->post('/forgot-password', ['email' => 'ada@example.com'])->assertSessionHas('status');
    }

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.6'])->post('/forgot-password', ['email' => 'ADA@example.com'])
        ->assertSessionHas('error', 'Too many attempts. Please try again in 60 minutes.');
});

it('limits reset links per visitor, whatever the address', function (): void {
    Notification::fake();

    foreach (range(1, 5) as $number) {
        post('/forgot-password', ['email' => "person{$number}@example.com"])->assertSessionHas('status');
    }

    $user = User::factory()->create();
    post('/forgot-password', ['email' => $user->email])->assertSessionHas('error', 'Too many attempts. Please try again in 1 minute.');

    Notification::assertNothingSent();
});

it('limits attempts to set a new password', function (): void {
    foreach (range(1, 10) as $ignored) {
        post('/reset-password')->assertSessionHasErrors('password');
    }

    post('/reset-password')->assertSessionHas('error', 'Too many attempts. Please try again in 1 minute.');
});

it('writes the reset mail', function (): void {
    $user = User::factory()->create();

    $mail = new ResetPassword('a-token')->toMail($user);

    expect($mail)
        ->toBeInstanceOf(MailMessage::class)
        ->subject->toBe('Reset your password')
        ->actionText->toBe('Reset Password');
});

it('renders the reset password screen from the mailed link', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
        get('/reset-password/'.$notification->token.'?email='.urlencode($user->email))->assertOk()->assertSeeHtml('value="'.$notification->token.'"')->assertSeeHtml('value="'.$user->email.'"');

        return true;
    });
});

it('resets the password with a valid token', function (): void {
    Notification::fake();
    Event::fake([PasswordReset::class]);
    $user = User::factory()->create();
    $oldRememberToken = $user->remember_token;
    post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
        post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'new-password',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your password has been reset.')
            ->assertRedirect(route('login'));

        return true;
    });

    $user->refresh();
    expect(Hash::check('new-password', $user->password))->toBeTrue()
        ->and($user->remember_token)->not->toBe($oldRememberToken);
    Event::assertDispatched(PasswordReset::class);
});

it('refuses an invalid link without telling whether the account exists', function (): void {
    $user = User::factory()->create();

    foreach ([$user->email, 'nobody@example.com'] as $email) {
        post('/reset-password', ['token' => 'not-a-real-token', 'email' => $email, 'password' => 'new-password'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('error', 'This reset link does not work any more. Request a new one below.');
    }

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

it('refuses a link without a usable address', function (string $query): void {
    get('/reset-password/a-token'.$query)->assertRedirect(route('password.request'))->assertSessionHas('error');
})->with(['', '?email=not-an-address', '?email[]=ada@example.com']);

it('refuses a new password that is too short', function (): void {
    $user = User::factory()->create();

    post('/reset-password', ['token' => Password::createToken($user), 'email' => $user->email, 'password' => 'short'])
        ->assertSessionHasErrors(['password' => 'The password field must be at least 8 characters.']);

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});
