<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('shows a published event to everyone and hides an event that is not public yet', function (): void {
    $published = Event::factory()->for(User::factory(), 'host')->create(['status' => 'published']);
    $inReview = Event::factory()->for(User::factory(), 'host')->create(['status' => 'review']);

    get(route('events.show', $published))->assertOk()->assertSee($published->title);
    get(route('events.show', $inReview))->assertNotFound();
    get(route('events.impact', $inReview))->assertNotFound();
    actingAs(User::factory()->create())->get(route('events.show', $inReview))->assertNotFound();
});

it('shows an event in review to its host and to support', function (): void {
    $event = Event::factory()->for(User::factory(), 'host')->create(['status' => 'review']);

    actingAs($event->host)->get(route('events.show', $event))->assertOk();
    actingAs(User::factory()->create(['role' => 'support']))->get(route('events.show', $event))->assertOk();
});

it('never shows the full name of a participant', function (): void {
    $event = Event::factory()->for(User::factory(), 'host')->create(['status' => 'published']);
    EventParticipant::factory()->for($event)->create(['name' => 'Anna de Vries']);
    EventParticipant::factory()->for($event)->create(['name' => 'Bram Jansen', 'show_name' => false]);

    get(route('events.show', $event))->assertOk()
        ->assertSeeText('Anna V.')
        ->assertDontSeeText('Anna de Vries')
        ->assertDontSeeText('Bram');
});

it('gives an upcoming event as a calendar file with its times in utc', function (): void {
    $event = Event::factory()->for(User::factory(), 'host')->create([
        'status' => 'published',
        'title' => 'Beach, dunes; and more',
        'starts_at' => now()->addYear()->setDate(now()->year + 1, 7, 1)->setTime(13, 30),
        'ends_at' => now()->addYear()->setDate(now()->year + 1, 7, 1)->setTime(15, 30),
    ]);
    $day = $event->starts_at->format('Ymd');

    get(route('events.calendar', $event))->assertOk()
        ->assertHeader('Content-Type', 'text/calendar; charset=utf-8')
        ->assertSeeHtml("DTSTART:{$day}T113000Z\r\nDTEND:{$day}T133000Z\r\nSUMMARY:Beach\\, dunes\\; and more\r\n");
});

it('has no calendar file for an event that is not public or has started', function (array $attributes): void {
    $event = Event::factory()->for(User::factory(), 'host')->create($attributes);

    get(route('events.calendar', $event))->assertNotFound();
})->with([
    'in review' => [['status' => 'review', 'starts_at' => '+1 week']],
    'started' => [['status' => 'published', 'starts_at' => '-1 hour']],
]);

it('shows how full an event is only from 40 percent', function (int $joined, bool $isShown): void {
    $event = Event::factory()->for(User::factory(), 'host')->create(['status' => 'published', 'starts_at' => now()->addWeek(), 'capacity' => 10]);
    EventParticipant::factory()->count($joined)->for($event)->create();

    foreach (['events.show', 'events.participants.create'] as $page) {
        $response = get(route($page, $event))->assertOk();
        $isShown ? $response->assertSeeText('of 10 spots taken') : $response->assertDontSeeText('spots');
    }
})->with([[3, false], [4, true]]);
