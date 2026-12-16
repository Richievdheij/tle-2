<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\Tag;
use App\Models\User;

use function Pest\Laravel\get;

it('Open event-page and check content', function (): void {
    get('/events')
        ->assertOk()
        ->assertSee('Events');
});

it('Apply filters and check results', function (): void {
    get('/events?searchValue=Beach')
        ->assertOk()
        ->assertSee('Events');
});

it('Apply multiple filters and check results', function (): void {
    get('https://tle-2.test/events?searchValue=beach&tags%5B%5D=Cleanup')
        ->assertOk()
        ->assertSee('Events')
        ->assertSee('Cleanup')
        ->assertDontSee('Beach');
});

it('Check no results', function (): void {
    get('/events?searchValue=testNoResult')
        ->assertOk()
        ->assertSee('Events');
});

it('filters within the search and only then offers to clear it', function (): void {
    $host = User::factory()->create();
    $publish = fn (string $title, string $tag): Event => tap(
        Event::factory()->for($host, 'host')->create(['title' => $title, 'status' => 'published', 'starts_at' => now()->addWeeks(2)]),
        fn (Event $event) => $event->tags()->attach(Tag::query()->firstOrCreate(['name' => $tag])),
    );
    $publish('Harbour morning', 'Cleanup');
    $publish('Harbour afternoon', 'Collection Drive');
    $publish('Forest morning', 'Cleanup');

    get(route('events.index'))->assertSee(['Harbour morning', 'Harbour afternoon', 'Forest morning'])->assertDontSee('Clear filters');
    get(route('events.index', ['searchValue' => 'Harbour']))->assertDontSee('Forest morning')->assertSee('Clear filters');
    get(route('events.index', ['searchValue' => 'Harbour', 'tags' => ['Cleanup']]))
        ->assertSee(['Harbour morning', 'Clear filters'])
        ->assertDontSee(['Harbour afternoon', 'Forest morning']);
    get(route('events.index', ['thisWeek' => 1]))->assertDontSee(['Harbour morning', 'Harbour afternoon', 'Forest morning']);
});
