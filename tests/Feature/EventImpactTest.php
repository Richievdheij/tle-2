<?php

declare(strict_types=1);

use App\Models\Donation;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\User;

use function Pest\Laravel\get;

function endedEvent(): Event
{
    return Event::factory()->for(User::factory(), 'host')->create([
        'status' => 'ended',
        'starts_at' => now()->subDays(2)->setTime(10, 0),
        'ends_at' => now()->subDays(2)->setTime(13, 0),
    ]);
}

it('keeps a draft private until the host publishes it', function (): void {
    $event = endedEvent();
    $result = $event->results()->create(['summary' => 'We cleared the beach.', 'message' => 'A thank-you still in draft']);

    get(route('events.impact', $event))->assertOk()
        ->assertSeeText('The results are on their way')
        ->assertDontSeeText('A thank-you still in draft');
    get(route('events.impact.report', $event))->assertNotFound();

    $result->update(['published_at' => now()]);

    get(route('events.impact', $event))->assertOk()->assertSeeText('A thank-you still in draft');
    get(route('events.impact.report', $event))->assertOk()->assertHeader('Content-Type', 'application/pdf');
});

it('shows no email addresses or full names', function (): void {
    $event = endedEvent();
    $event->results()->create(['summary' => 'We cleared the beach.', 'message' => 'Thank you!', 'published_at' => now()]);
    $shown = EventParticipant::factory()->for($event)->create(['name' => 'Sanne Vlietstra']);
    $hidden = EventParticipant::factory()->for($event)->create(['name' => 'Quinten Zwanenburg', 'show_name' => false]);
    Donation::factory()->for($event)->create(['donor_email' => 'donor@example.org', 'status' => 'paid']);

    get(route('events.impact', $event))->assertOk()
        ->assertSeeText('Sanne V.')
        ->assertDontSee(['Vlietstra', 'Quinten', 'Zwanenburg'])
        ->assertDontSee([$event->host->email, $shown->email, $hidden->email, 'donor@example.org']);
});
