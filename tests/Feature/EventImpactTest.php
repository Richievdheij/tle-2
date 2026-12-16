<?php

declare(strict_types=1);

use App\Models\Donation;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\EventResult;
use App\Models\Tag;
use App\Models\User;
use App\Support\Events\ImpactReport;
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

    expect(ImpactReport::html($event))->toContain('people took part')
        ->not->toContain('Sanne')
        ->not->toContain('Quinten')
        ->not->toContain('@example');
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

it('links the report to the site it is downloaded from', function (): void {
    $event = endedEvent();
    $event->results()->create(['summary' => 'We cleared the beach.', 'message' => 'Thank you!', 'published_at' => now()]);

    $pdf = get("http://live.example.org/events/{$event->id}/impact/report")->assertOk()->streamedContent();

    expect($pdf)->toContain("http://live.example.org/events/{$event->id}/impact");
});

it('names the downloaded report after the event', function (): void {
    $event = endedEvent();
    $event->update(['title' => 'Café/Beach: 100% "clean"']);
    $event->results()->create(['summary' => 'We cleared the beach.', 'message' => 'Thank you!', 'published_at' => now()]);

    get(route('events.impact.report', $event))->assertOk()->assertDownload('Impact report - Cafe Beach 100 clean - OceanCleanse.pdf');
    expect(ImpactReport::fileName($event))->toBe('Impact report - Café Beach 100 clean - OceanCleanse.pdf');
});

it('keeps the report to three pages with the longest texts and the most photos', function (): void {
    Storage::fake('public')->put('photo.jpg', UploadedFile::fake()->image('photo.jpg', 900, 600)->getContent());
    $event = endedEvent();
    $words = fn (int $length): string => mb_substr(str_repeat('clean beach ', $length), 0, $length);
    $event->tags()->attach(Tag::factory()->count(2)->create());
    $event->update(['title' => $words(255), 'location' => $words(255), 'goal' => $words(255), 'impact' => $words(500)]);
    EventParticipant::factory()->for($event)->create();
    Donation::factory()->for($event)->create(['status' => 'paid']);
    $result = $event->results()->create([
        'summary' => $words(EventResult::MAX_SUMMARY),
        'message' => $words(EventResult::MAX_MESSAGE),
        'own_results' => array_fill(0, EventResult::MAX_OWN_RESULTS, ['name' => str_repeat('w', EventResult::MAX_NAME), 'type' => 'euro', 'amount' => '999999.55']),
        'published_at' => now(),
    ]);

    foreach (range(1, EventResult::MAX_PHOTOS) as $position) {
        $result->images()->create(['path' => 'photo.jpg', 'position' => $position]);
    }

    $pages = fn (): int => (int) preg_match_all('/\/Type \/Page\b/', ImpactReport::pdf($event->refresh()));
    expect($pages())->toBe(3);

    $result->update(['message' => str_repeat("a\n\n", intdiv(EventResult::MAX_MESSAGE, 3))]);
    expect($pages())->toBeLessThanOrEqual(3);
});

it('keeps the post within the 280 characters of X', function (): void {
    $event = endedEvent();
    $event->update(['title' => str_repeat('a', 255), 'location' => str_repeat('b', 255)]);
    $charactersOfALink = 23;

    foreach ([ShareMessage::forImpact($event), ShareMessage::forInvitation($event)] as $share) {
        expect(mb_strlen(str_replace($share->url, '', $share->text)) + $charactersOfALink)->toBeLessThanOrEqual(280);
    }
});
