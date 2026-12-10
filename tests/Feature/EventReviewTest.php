<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function (): void {
    Storage::fake('public');
});

it('allows support and admins to see only upcoming events in review', function (string $role): void {
    $user = User::factory()->create(['role' => $role]);
    $review = Event::factory()->create(['host_id' => $user->id, 'title' => 'Review event', 'status' => 'review']);
    Event::factory()->create(['host_id' => $user->id, 'title' => 'Published event', 'status' => 'published']);
    Event::factory()->create(['host_id' => $user->id, 'title' => 'Past event', 'status' => 'review', 'starts_at' => now()->subDay()]);

    actingAs($user)->get(route('support.events.index'))
        ->assertOk()
        ->assertSee('Review event')
        ->assertDontSee('Published event')
        ->assertDontSee('Past event')
        ->assertSeeHtml(route('support.events.show', $review));
})->with(['support', 'admin']);

it('redirects guests and denies other users access to the review pages', function (): void {
    $event = Event::factory()->create(['status' => 'review']);
    $supporter = User::factory()->create(['role' => 'supporter']);

    get(route('support.events.index'))->assertRedirect(route('login'));
    get(route('support.events.show', $event))->assertRedirect(route('login'));
    actingAs($supporter)->get(route('support.events.index'))->assertForbidden();
    actingAs($supporter)->get(route('support.events.show', $event))->assertForbidden();
    actingAs(User::factory()->create(['role' => 'support']))->get(route('support.events.show', $event))->assertOk();
});

it('shows the review link in both account menus only to support and admins', function (string $role, bool $visible): void {
    $response = actingAs(User::factory()->create(['role' => $role]))->get('/');
    $response->assertOk();

    expect(substr_count($response->content(), 'href="'.route('support.events.index').'"'))
        ->toBe($visible ? 2 : 0);
})->with([['support', true], ['admin', true], ['supporter', false]]);

it('does not show the review link to guests', function (): void {
    get('/')->assertDontSeeHtml('href="'.route('support.events.index').'"');
});

it('allows support and admins to approve or reject review events', function (string $role, string $action, string $status): void {
    $user = User::factory()->create(['role' => $role]);
    $event = Event::factory()->create(['host_id' => $user->id, 'status' => 'review']);

    actingAs($user)->patch(route('support.events.'.$action, $event))
        ->assertRedirect(route('support.events.index'));

    expect($event->refresh()->status)->toBe($status);
})->with([
    ['support', 'approve', 'published'],
    ['admin', 'approve', 'published'],
    ['support', 'reject', 'rejected'],
    ['admin', 'reject', 'rejected'],
]);

it('blocks guests and other users from review actions', function (string $action): void {
    $host = User::factory()->create(['role' => 'supporter']);
    $event = Event::factory()->create(['host_id' => $host->id, 'status' => 'review']);
    $url = route('support.events.'.$action, $event);

    $this->patch($url)->assertRedirect(route('login'));
    actingAs($host)->patch($url)->assertForbidden();
    expect($event->refresh()->status)->toBe('review');
})->with(['approve', 'reject']);

it('does not allow actions on events that are no longer in review', function (string $action): void {
    $user = User::factory()->create(['role' => 'support']);
    $event = Event::factory()->create(['host_id' => $user->id, 'status' => 'published']);

    actingAs($user)->patch(route('support.events.'.$action, $event))->assertForbidden();
    expect($event->refresh()->status)->toBe('published');
})->with(['approve', 'reject']);

it('shows an empty state when no events need review', function (): void {
    actingAs(User::factory()->create(['role' => 'support']))
        ->get(route('support.events.index'))
        ->assertOk()->assertSee('There are no events awaiting review.');
});

it('shows the next three review events on the dashboard in order', function (string $role): void {
    $user = User::factory()->create(['role' => $role]);
    $events = [
        ['title' => 'Later event', 'starts_at' => now()->addDays(3), 'created_at' => now()->subDays(1)],
        ['title' => 'Older submission', 'starts_at' => now()->addDays(2)->startOfDay(), 'created_at' => now()->subDays(2)],
        ['title' => 'Newer submission', 'starts_at' => now()->addDays(2)->startOfDay(), 'created_at' => now()->subDay()],
        ['title' => 'First event', 'starts_at' => now()->addDay(), 'created_at' => now()->subDays(3)],
        ['title' => 'Past event', 'starts_at' => now()->subDay(), 'created_at' => now()],
    ];

    foreach ($events as $event) {
        Event::factory()->create([...$event, 'status' => 'review']);
    }
    Event::factory()->create(['title' => 'Published event', 'status' => 'published']);

    actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['First event', 'Newer submission', 'Older submission'])
        ->assertDontSee('Later event')
        ->assertDontSee('Past event')
        ->assertDontSee('Published event')
        ->assertSeeHtml(route('support.events.index'));
})->with(['support', 'admin']);

it('does not show the dashboard review overview to other users', function (): void {
    $user = User::factory()->create(['role' => 'supporter']);
    Event::factory()->create(['title' => 'Private review event', 'status' => 'review']);

    actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Events awaiting review')
        ->assertDontSee('Private review event');
});

it('shows an empty dashboard review overview to support', function (): void {
    actingAs(User::factory()->create(['role' => 'support']))->get(route('dashboard'))
        ->assertOk()
        ->assertSee('There are no upcoming events awaiting review.');
});
