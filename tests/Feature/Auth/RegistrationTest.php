<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;

use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('renders the registration screen', function (): void {
    get('/register')->assertOk()->assertSeeHtml('autocomplete="new-password"');
});

it('registers a new user, logs them in and announces it', function (): void {
    Event::fake([Registered::class]);

    $response = post('/register', [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
    $user = User::query()->where('email', 'test@example.com')->firstOrFail();
    expect($user->name)->toBe('Test User');
    Event::assertDispatched(Registered::class, fn (Registered $event): bool => $event->user->is($user));
});

it('refuses an email address that already has an account', function (): void {
    User::factory()->create(['email' => 'taken@example.com']);

    $response = post('/register', [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'taken@example.com',
        'password' => 'password',
    ]);

    assertGuest();
    assertDatabaseCount('users', 1);
    $response->assertSessionHasErrors(['email' => 'The email has already been taken.']);
});

it('refuses a password that is too short', function (): void {
    $response = post('/register', [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'password' => 'short',
    ]);

    assertGuest();
    assertDatabaseCount('users', 0);
    $response->assertSessionHasErrors(['password' => 'The password field must be at least 8 characters.']);
});

it('refuses an email address with capitals', function (): void {
    $response = post('/register', [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'Test@Example.com',
        'password' => 'password',
    ]);

    assertGuest();
    $response->assertSessionHasErrors(['email' => 'The email field must be lowercase.']);
});
