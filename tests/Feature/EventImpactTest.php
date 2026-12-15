<?php

declare(strict_types=1);

use App\Models\Donation;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\User;
use App\Support\Events\ShareMessage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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
        ->assertDontSeeText('A thank-you still in draft')
        ->assertDontSee('We cleared the beach.');
    get(route('events.impact.report', $event))->assertNotFound();
    get(route('events.impact.qr', $event))->assertNotFound();

    $result->update(['published_at' => now()]);

    get(route('events.impact', $event))->assertOk()->assertSeeText('A thank-you still in draft');
    get(route('events.impact.report', $event))->assertOk()->assertHeader('Content-Type', 'application/pdf');
    get(route('events.impact.qr', $event))->assertOk()->assertHeader('Content-Type', 'image/png');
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

it('keeps the photos of a draft out of the preview of a shared link', function (): void {
    Storage::fake('public')->put('photo.jpg', UploadedFile::fake()->image('photo.jpg', 900, 600)->getContent());
    $event = endedEvent();
    $result = $event->results()->create(['summary' => 'We cleared the beach.', 'message' => 'Thank you!']);
    $withoutPhoto = get(route('events.share-image', $event))->assertOk()->getContent();
    $result->images()->create(['path' => 'photo.jpg', 'position' => 0]);

    expect(get(route('events.share-image', $event))->getContent())->toBe($withoutPhoto);

    $result->update(['published_at' => now()]);

    expect(get(route('events.share-image', $event))->getContent())->not->toBe($withoutPhoto);
});

it('keeps the post within the 280 characters of X', function (): void {
    $event = endedEvent();
    $event->update(['title' => str_repeat('a', 255), 'location' => str_repeat('b', 255)]);
    $charactersOfALink = 23;

    foreach ([ShareMessage::forImpact($event), ShareMessage::forInvitation($event)] as $share) {
        expect(mb_strlen(str_replace($share->url, '', $share->text)) + $charactersOfALink)->toBeLessThanOrEqual(280);
    }
});
