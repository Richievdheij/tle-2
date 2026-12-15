<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

function openEvent(): Event
{
    return Event::factory()->for(User::factory(), 'host')->create([
        'status' => 'published',
        'starts_at' => now()->addWeek(),
        'ends_at' => now()->addWeek()->addHours(3),
    ]);
}

it('lets a guest join with only a name and email, anonymously if they want', function (): void {
    $event = openEvent();

    post(route('events.participants.store', $event), ['name' => 'Anna de Vries', 'email' => 'anna@example.com', 'anonymous' => '1'])
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('status', "You're signed up as Anna de Vries (anna@example.com). See you there!")
        ->assertSessionHas('share_url', route('events.show', $event));

    $participant = $event->participants()->sole();
    expect($participant->email)->toBe('anna@example.com')
        ->and($participant->user_id)->toBeNull()
        ->and($participant->show_name)->toBeFalse();
});

it('signs a supporter up with their account details', function (): void {
    $event = openEvent();
    $user = User::factory()->create();

    actingAs($user)->post(route('events.participants.store', $event), ['name' => 'Someone else', 'email' => 'other@example.com'])
        ->assertRedirect(route('events.show', $event));

    $participant = $event->participants()->sole();
    expect($participant->user_id)->toBe($user->id)
        ->and($participant->email)->toBe($user->email)
        ->and($participant->show_name)->toBeTrue();
});

it('does not sign the same person up twice, but lets them back in after cancelling', function (): void {
    $event = openEvent();
    $input = ['name' => 'Anna de Vries', 'email' => 'anna@example.com'];

    post(route('events.participants.store', $event), $input);
    post(route('events.participants.store', $event), $input)->assertSessionHasErrors(['email' => 'You have already signed up for this event.']);
    expect($event->participants()->count())->toBe(1);

    EventParticipant::query()->update(['status' => 'cancelled', 'cancelled_at' => now()]);
    post(route('events.participants.store', $event), $input)->assertSessionHasNoErrors();
    expect($event->participants()->sole()->status->tookPart())->toBeTrue();
});

it('only opens sign-up for a published event that has not started', function (): void {
    $inReview = Event::factory()->for(User::factory(), 'host')->create(['status' => 'review', 'starts_at' => now()->addWeek()]);
    $started = Event::factory()->for(User::factory(), 'host')->create(['status' => 'published', 'starts_at' => now()->subHour()]);
    $input = ['name' => 'Anna de Vries', 'email' => 'anna@example.com'];

    get(route('events.participants.create', $inReview))->assertNotFound();
    post(route('events.participants.store', $started), $input)->assertForbidden();
    get(route('events.participants.create', openEvent()))->assertOk();
    expect(EventParticipant::query()->count())->toBe(0);
});

it('refuses a sign-up once the event is full', function (): void {
    $event = openEvent();
    $event->update(['capacity' => 1]);
    EventParticipant::factory()->for($event)->create();

    post(route('events.participants.store', $event), ['name' => 'Anna de Vries', 'email' => 'anna@example.com'])->assertForbidden();
    expect($event->participants()->count())->toBe(1);
});
