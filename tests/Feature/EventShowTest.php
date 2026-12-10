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
