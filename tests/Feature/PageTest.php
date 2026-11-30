<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Routing\Route as RouteDefinition;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/*
 * The smoke test of US-00 (#4): every page loads, or sends a guest to the login.
 * A new page belongs in one of the two lists below; the last test fails until it
 * is there.
 */

/** @return array<string, array{0: string, 1: array<string, int>, 2: string|Closure(): string}> */
function publicPages(): array
{
    return [
        'home' => ['home', [], fn (): string => config()->string('app.name')],
        'about' => ['about', [], 'About us'],
        'faq' => ['faq', [], 'Frequently asked questions'],
        'privacy' => ['privacy', [], 'Privacy'],
        'contact' => ['contact', [], 'Contact'],
        'events.index' => ['events.index', [], 'Events'],
        'events.show' => ['events.show', ['event' => 1], 'Event'],
        'events.registrations.create' => ['events.registrations.create', ['event' => 1], 'Sign up'],
        'events.registrations.confirmation' => ['events.registrations.confirmation', ['event' => 1], 'Sign-up confirmed'],
        'events.registrations.leave' => ['events.registrations.leave', ['event' => 1], 'Leave event'],
        'events.impact' => ['events.impact', ['event' => 1], 'Impact'],
        'donate' => ['donate', [], 'Donate'],
        'donations.confirmation' => ['donations.confirmation', [], 'Donation confirmed'],
    ];
}

/** @return array<string, array{0: string, 1: array<string, int>, 2: string}> */
function signedInPages(): array
{
    return [
        'dashboard' => ['dashboard', [], 'Dashboard'],
        'profile.edit' => ['profile.edit', [], 'Profile'],
        'donations.index' => ['donations.index', [], 'My donations'],
        'donations.monthly.edit' => ['donations.monthly.edit', [], 'Monthly donation'],
        'events.create' => ['events.create', [], 'Host an event'],
        'events.edit' => ['events.edit', ['event' => 1], 'Edit event'],
        'events.host.show' => ['events.host.show', ['event' => 1], 'Manage event'],
        'events.host.end' => ['events.host.end', ['event' => 1], 'End event'],
        'events.host.message' => ['events.host.message', ['event' => 1], 'Message participants'],
        'support.reviews.index' => ['support.reviews.index', [], 'Event reviews'],
        'support.reviews.show' => ['support.reviews.show', ['event' => 1], 'Review event'],
        'support.supporters.index' => ['support.supporters.index', [], 'Supporters'],
        'support.supporters.show' => ['support.supporters.show', ['user' => 1], 'Supporter'],
        'support.questions.index' => ['support.questions.index', [], 'Questions'],
        'admin.index' => ['admin.index', [], 'Admin'],
        'admin.statistics.index' => ['admin.statistics.index', [], 'Statistics'],
        'admin.roles.index' => ['admin.roles.index', [], 'Roles'],
    ];
}

it('shows a public page to a guest', function (string $name, array $parameters, string $title): void {
    get(route($name, $parameters))
        ->assertOk()
        ->assertSeeHtmlInOrder(['<h1', $title, '</h1>']);
})->with(publicPages());

it('sends a guest to the login for a signed-in page', function (string $name, array $parameters): void {
    get(route($name, $parameters))->assertRedirect(route('login'));
})->with(signedInPages());

it('shows a signed-in page to a signed-in user', function (string $name, array $parameters, string $title): void {
    actingAs(User::factory()->create())
        ->get(route($name, $parameters))
        ->assertOk()
        ->assertSeeHtmlInOrder(['<h1', $title, '</h1>']);
})->with(signedInPages());

it('lists every page in the smoke test', function (): void {
    $pages = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RouteDefinition $route): bool => in_array('GET', $route->methods(), true))
        ->filter(fn (RouteDefinition $route): bool => str_starts_with($route->getActionName(), 'App\\Http\\Controllers\\'))
        ->reject(fn (RouteDefinition $route): bool => str_starts_with($route->getActionName(), 'App\\Http\\Controllers\\Auth\\'))
        ->map(fn (RouteDefinition $route): ?string => $route->getName())
        ->sort()
        ->values()
        ->all();

    $listed = collect(publicPages())->merge(signedInPages())->keys()->sort()->values()->all();

    expect($pages)->toBe($listed);
});
