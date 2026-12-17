<?php

declare(strict_types=1);

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\from;
use function Pest\Laravel\postJson;

beforeEach(function (): void {
    Route::post('/expired', fn (): never => throw new TokenMismatchException)->middleware('web');
});

it('returns to the form with its input, but never with a password', function (): void {
    from(route('login'))->post('/expired', ['email' => 'ada@example.com', 'password' => 'a-long-password'])
        ->assertRedirect(route('login'))
        ->assertSessionHas('error')
        ->assertSessionHasInput('email', 'ada@example.com')
        ->assertSessionMissing('_old_input.password');
});

it('still answers a background request with a 419', function (): void {
    postJson('/expired')->assertStatus(419);
});
