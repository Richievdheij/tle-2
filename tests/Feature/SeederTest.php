<?php

use App\Support\Faker\Events\EventDetails;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('database seeder creates the expected tags', function () {
    /** @var \Tests\TestCase $this */

    $this->seed();

    // Testing for the users
    foreach (['supporter', 'support'] as $role) {
        $this->assertDatabaseHas('users', [
            'role' => $role,
        ]);
    }

    // Testig for the events
    $this->assertDatabaseCount('events', 10);

    $expectedDetails = collect((new EventDetails())->all());

    $events = DB::table('events')->get();

    expect($events)->not->toBeEmpty();

    foreach ($events as $event) {
        $hasMatchingDetails = $expectedDetails->contains(
            fn(array $details) =>
            $details['goal'] === $event->goal
                && $details['impact'] === $event->impact
                && $details['location'] === $event->location
        );

        expect($hasMatchingDetails)->toBeTrue();
    }


    // Testing for the tags
    foreach (['Clean up', 'Collection'] as $name) {
        $this->assertDatabaseHas('tags', [
            'name' => $name,
        ]);
    }
});
