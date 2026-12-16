<?php

declare(strict_types=1);

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;

it('lets an admin give and take away support access', function (string $from, string $to): void {
    $user = User::factory()->create(['role' => $from]);

    actingAs(User::factory()->create(['role' => 'admin']))
        ->patch(route('admin.users.update-role', $user), ['role' => $to])
        ->assertRedirect(route('admin.users.index'));

    expect($user->refresh()->role)->toBe($to);
})->with([['supporter', 'support'], ['support', 'supporter']]);

it('keeps everyone but admins out', function (): void {
    $user = User::factory()->create(['role' => 'supporter']);

    get(route('admin.users.index'))->assertRedirect(route('login'));
    patch(route('admin.users.update-role', $user), ['role' => 'support'])->assertRedirect(route('login'));

    foreach (['supporter', 'support'] as $role) {
        actingAs(User::factory()->create(['role' => $role]));

        get(route('admin.users.index'))->assertForbidden();
        patch(route('admin.users.update-role', $user), ['role' => 'support'])->assertForbidden();
    }

    expect($user->refresh()->role)->toBe('supporter');
});

it('does not let an admin change their own role or that of another admin', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $otherAdmin = User::factory()->create(['role' => 'admin']);

    foreach ([$admin, $otherAdmin] as $target) {
        actingAs($admin)->patch(route('admin.users.update-role', $target), ['role' => 'supporter'])->assertForbidden();

        expect($target->refresh()->role)->toBe('admin');
    }
});

it('does not let an admin make someone else an admin', function (): void {
    $user = User::factory()->create(['role' => 'supporter']);

    actingAs(User::factory()->create(['role' => 'admin']))
        ->patch(route('admin.users.update-role', $user), ['role' => 'admin'])
        ->assertSessionHasErrors('role');

    expect($user->refresh()->role)->toBe('supporter');
});

it('shows the role button only for accounts the admin may change', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'supporter']);

    actingAs($admin)->get(route('admin.users.index'))
        ->assertOk()
        ->assertSeeHtml(route('admin.users.update-role', $user))
        ->assertDontSeeHtml(route('admin.users.update-role', $admin));
});
