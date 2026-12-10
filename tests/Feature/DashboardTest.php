<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('shows only the events you host and the events you joined', function (): void {
    $user = User::factory()->create(['role' => 'admin']);
    Event::factory()->for($user, 'host')->create(['title' => 'Hosted event', 'status' => 'published']);
    EventParticipant::factory()->for(Event::factory()->create(['title' => 'Joined event', 'status' => 'published']))->create(['user_id' => $user->id, 'email' => $user->email]);
    EventParticipant::factory()->cancelled()->for(Event::factory()->create(['title' => 'Cancelled event', 'status' => 'published']))->create(['email' => $user->email]);
    Event::factory()->create(['title' => 'Someone else in review', 'status' => 'review']);

    actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Hosted event')
        ->assertSee('Joined event')
        ->assertDontSee('Cancelled event')
        ->assertDontSee('Someone else in review');
});
