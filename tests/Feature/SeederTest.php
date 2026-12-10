<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');
    $this->seed();
});

it('seeds one account for each role', function (): void {
    expect(User::query()->where('email', 'test@example.com')->value('role'))->toBe('supporter')
        ->and(User::query()->where('email', 'support@example.com')->value('role'))->toBe('support')
        ->and(User::query()->where('email', 'admin@example.com')->value('role'))->toBe('admin');
});

it('gives the test account an empty, a half-full and a full event, and one to join', function (): void {
    $test = User::query()->where('email', 'test@example.com')->sole();
    $upcoming = Event::query()->with('participants')->where('host_id', $test->id)->where('status', 'published')->where('starts_at', '>', now())->get();

    expect($upcoming->map(fn (Event $event): string => match (true) {
        $event->participantCount() === 0 => 'empty',
        $event->isFull() => 'full',
        default => 'half',
    })->sort()->values()->all())->toBe(['empty', 'full', 'half'])
        ->and(Event::query()->where('status', 'published')->where('host_id', '!=', $test->id)->get()->contains(fn (Event $event): bool => $event->isOpenForSignUp()))->toBeTrue()
        ->and(Event::query()->awaitingReview()->count())->toBeGreaterThan(3);
});
