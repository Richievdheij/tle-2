<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Routing\Route as RouteDefinition;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/*
 * Every page loads, or sends a guest to the login. A new page belongs in one of
 * the two lists below; the last test fails until it is there.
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
        'events.impact' => ['events.impact', ['event' => 1], 'Impact'],
        'events.sign-up' => ['events.sign-up', ['event' => 1], 'Sign up'],
        'events.sign-up.confirmation' => ['events.sign-up.confirmation', ['event' => 1], 'You are signed up'],
        'events.leave' => ['events.leave', ['event' => 1], 'Leave event'],
        'donate' => ['donate', [], 'Donate'],
        'donate.confirmation' => ['donate.confirmation', [], 'Thank you for your donation'],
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
        'host.events.create' => ['host.events.create', [], 'Host an event'],
        'host.events.show' => ['host.events.show', ['event' => 1], 'Manage event'],
        'host.events.edit' => ['host.events.edit', ['event' => 1], 'Edit event'],
        'host.events.results.create' => ['host.events.results.create', ['event' => 1], 'End event'],
        'support.reviews.index' => ['support.reviews.index', [], 'Events to review'],
        'support.reviews.show' => ['support.reviews.show', ['event' => 1], 'Review event'],
        'support.supporters.index' => ['support.supporters.index', [], 'Supporters'],
        'support.supporters.show' => ['support.supporters.show', ['user' => 1], 'Supporter'],
        'support.questions.index' => ['support.questions.index', [], 'Questions'],
        'support.questions.show' => ['support.questions.show', ['question' => 1], 'Question'],
        'admin.dashboard' => ['admin.dashboard', [], 'Admin'],
        'admin.statistics' => ['admin.statistics', [], 'Statistics'],
        'admin.users.index' => ['admin.users.index', [], 'Users and roles'],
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
