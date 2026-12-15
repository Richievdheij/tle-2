<?php

declare(strict_types=1);

use App\Actions\WrapUpEvent;
use App\Events\EventWrappedUp;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\EventResult;
use App\Models\User;
use App\Support\Events\EventFigures;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event as EventFacade;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/**
 * @param  array<string, mixed>  $attributes
 */
function overEvent(array $attributes = []): Event
{
    return Event::factory()->for(User::factory(), 'host')->create([
        'status' => 'published',
        'starts_at' => now()->subDays(2)->setTime(10, 0),
        'ends_at' => now()->subDays(2)->setTime(13, 0),
        ...$attributes,
    ]);
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function wrapUpInput(array $overrides = []): array
{
    return [
        'action' => 'confirm',
        'summary' => 'We cleared the beach.',
        'message' => 'Thank you all!',
        'donations_open' => '1',
        ...$overrides,
    ];
}

it('lets only the host wrap up the event', function (): void {
    $event = overEvent();

    get(route('host.events.wrap-up.edit', $event))->assertRedirect(route('login'));
    actingAs(User::factory()->create())->get(route('host.events.wrap-up.edit', $event))->assertForbidden();
    actingAs(User::factory()->create())->put(route('host.events.wrap-up.update', $event), wrapUpInput())->assertForbidden();
    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))->assertOk()->assertSee('Ended, not published yet');
});

it('lets an admin wrap up any event at any time, while support only reviews', function (): void {
    $event = overEvent(['starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addHours(2)]);

    actingAs(User::factory()->create(['role' => 'support']))->get(route('host.events.wrap-up.edit', $event))->assertForbidden();
    actingAs(User::factory()->create(['role' => 'admin']))->get(route('host.events.wrap-up.edit', $event))->assertOk();
});

it('shows the photo of the event, or the ocean when there is none', function (?string $path, string $shown): void {
    Storage::fake('public')->put('banners/beach.jpg', 'photo');
    $event = overEvent(['image_path' => $path]);

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))->assertOk()->assertSeeHtml($shown);
})->with([
    'stored photo' => ['banners/beach.jpg', 'storage/banners/beach.jpg"'],
    'file is gone' => ['banners/gone.jpg', 'images/home/hero-ocean.webp"'],
]);

it('does not open before the event has started', function (string $status, int $hours): void {
    $event = overEvent(['status' => $status, 'starts_at' => now()->addHours($hours), 'ends_at' => now()->addHours($hours + 2)]);

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))->assertForbidden();
})->with([
    'still to come' => ['published', 1],
    'never approved' => ['review', -5],
]);

it('announces only the first publication, so nobody gets the thank-you twice', function (): void {
    EventFacade::fake([EventWrappedUp::class]);
    $event = overEvent();
    $url = route('host.events.wrap-up.update', $event);

    actingAs($event->host)->put($url, ['action' => 'draft']);
    EventFacade::assertNotDispatched(EventWrappedUp::class);

    actingAs($event->host)->put($url, wrapUpInput());
    actingAs($event->host)->put($url, wrapUpInput(['summary' => 'A small correction.']));
    EventFacade::assertDispatchedTimes(EventWrappedUp::class, 1);
});

it('announces the first publication once, also when two confirmations overlap', function (): void {
    EventFacade::fake([EventWrappedUp::class]);
    $event = overEvent();
    $event->results()->create(['summary' => 'A draft.']);
    $isPublishedByOther = false;

    // The other request publishes right after this one has read the results: both saw them unpublished.
    EventResult::retrieved(function (EventResult $result) use (&$isPublishedByOther): void {
        if (! $isPublishedByOther) {
            $isPublishedByOther = true;
            EventResult::query()->whereKey($result->getKey())->update(['published_at' => now()]);
        }
    });

    app(WrapUpEvent::class)->handle($event, ['summary' => 'We cleared the beach.', 'message' => 'Thank you all!'], [], 0, publish: true);

    EventFacade::assertNotDispatched(EventWrappedUp::class);
});

it('works out the results from sign-ups and paid donations', function (): void {
    $event = overEvent();
    $donor = EventParticipant::factory()->for($event)->create();
    EventParticipant::factory()->for($event)->create();
    EventParticipant::factory()->for($event)->cancelled()->create();
    EventParticipant::factory()->for($event)->noShow()->create();
    Donation::factory()->for($event)->create(['donor_email' => mb_strtoupper($donor->email), 'amount' => 25]);
    Donation::factory()->count(2)->for($event)->create(['donor_email' => 'visitor@example.com', 'amount' => 10.5]);
    Donation::factory()->for($event)->create(['amount' => 500, 'status' => 'pending']);

    $figures = EventFigures::for($event);

    expect($figures->raisedByParticipants)->toBe(25.0)
        ->and($figures->raisedByVisitors)->toBe(21.0)
        ->and($figures->donationCount)->toBe(3)
        ->and($figures->otherDonors)->toBe(1)
        ->and($figures->tookPart)->toBe(2)
        ->and($figures->volunteerHours())->toBe(6.0)
        ->and($figures->hours)->toBe(3.0);

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))
        ->assertSeeText('€46')
        ->assertSeeTextInOrder(['Your thank-you goes to', '1 person']);
});

it('saves an unfinished draft without ending the event', function (): void {
    $event = overEvent();
    $halfResult = ['name' => 'bags of litter', 'type' => 'number', 'amount' => null];

    actingAs($event->host)
        ->put(route('host.events.wrap-up.update', $event), ['action' => 'draft', 'summary' => str_repeat('a', 400), 'own_results' => [$halfResult]])
        ->assertSessionHasNoErrors()
        ->assertSessionMissing('share_url')
        ->assertRedirect(route('host.events.wrap-up.edit', $event));

    $result = $event->results()->sole();
    expect($result->summary)->toHaveLength(400)
        ->and($result->message)->toBeNull()
        ->and($result->own_results)->toBe([$halfResult])
        ->and($result->donations_open)->toBeFalse()
        ->and($result->published_at)->toBeNull()
        ->and($event->refresh()->status)->toBe('published');
});

it('asks to confirm before publishing, also without JavaScript', function (): void {
    $event = overEvent();
    $url = route('host.events.wrap-up.update', $event);

    actingAs($event->host)->put($url, wrapUpInput(['action' => 'publish']))
        ->assertRedirect(route('host.events.wrap-up.edit', $event).'#confirm-publish')
        ->assertSessionHas('confirm-publish');

    expect($event->results()->sole()->published_at)->toBeNull()
        ->and($event->refresh()->status)->toBe('published');

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))->assertSeeHtml('data-modal-show');

    actingAs($event->host)->put($url, wrapUpInput())->assertSessionMissing('confirm-publish');
    actingAs($event->host)->put($url, wrapUpInput(['action' => 'publish']))->assertSessionMissing('confirm-publish');

    expect($event->results()->sole()->published_at)->not->toBeNull();
});

it('publishes the results and ends the event, also before its planned end', function (): void {
    $this->freezeSecond();
    $event = overEvent(['starts_at' => now()->subHours(2), 'ends_at' => now()->addHour()]);
    [$chosen, $leftOut] = EventParticipant::factory()->count(2)->for($event)->create()->all();

    actingAs($event->host)->put(route('host.events.wrap-up.update', $event), wrapUpInput([
        'message' => str_repeat('a', 1998)."\r\n".'b',
        'recipients' => [$chosen->id],
        'own_results' => [
            ['name' => '', 'type' => 'number', 'amount' => ''],
            ['name' => 'of our goal reached', 'type' => 'percent', 'amount' => '1000'],
        ],
    ]))->assertSessionHasNoErrors()->assertRedirect(route('events.impact', $event))->assertSessionHas('share_url', route('events.impact', $event));

    $result = $event->results()->sole();
    expect($result->published_at)->not->toBeNull()
        ->and($result->own_results)->toBe([['name' => 'of our goal reached', 'type' => 'percent', 'amount' => '1000']])
        ->and($event->refresh()->status)->toBe('ended')
        ->and(EventFigures::for($event)->hours)->toBe(2.0)
        ->and($chosen->refresh()->gets_thank_you)->toBeTrue()
        ->and($leftOut->refresh()->gets_thank_you)->toBeFalse();

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))->assertSee('Save changes')->assertDontSee('Save as draft');
});

it('refuses to publish what does not fit', function (array $overrides, string $field): void {
    $event = overEvent();

    actingAs($event->host)
        ->put(route('host.events.wrap-up.update', $event), wrapUpInput($overrides))
        ->assertSessionHasErrors($field);

    expect($event->results()->exists())->toBeFalse()
        ->and($event->refresh()->status)->toBe('published');
})->with([
    'no thank-you' => [['message' => ''], 'message'],
    'summary too long' => [['summary' => str_repeat('a', 301)], 'summary'],
    'result without amount' => [['own_results' => [['name' => 'bags of litter', 'type' => 'number', 'amount' => '']]], 'own_results.0.amount'],
    'description too long' => [['own_results' => [['name' => str_repeat('a', 51), 'type' => 'euro', 'amount' => '1']]], 'own_results.0.name'],
    'negative result' => [['own_results' => [['name' => 'bags', 'type' => 'number', 'amount' => '-1']]], 'own_results.0.amount'],
    'unlikely percentage' => [['own_results' => [['name' => 'recycled', 'type' => 'percent', 'amount' => '102049']]], 'own_results.0.amount'],
    'number too high' => [['own_results' => [['name' => 'bags', 'type' => 'number', 'amount' => '1000000']]], 'own_results.0.amount'],
    'three own results' => [['own_results' => array_fill(0, 3, ['name' => 'bags', 'type' => 'number', 'amount' => '1'])], 'own_results'],
]);

it('chooses nobody who signed up until the host does, but always thanks who only donated', function (): void {
    $event = overEvent();
    EventParticipant::factory()->count(2)->for($event)->create();
    Donation::factory()->for($event)->create();

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))
        ->assertSeeText('Your thank-you goes to 1 person')
        ->assertSeeText('0 of 2 who signed up, and 1 who only donated.');
});

it('leaves the participants of another event alone', function (): void {
    $event = overEvent();
    $stranger = EventParticipant::factory()->for(overEvent())->create(['gets_thank_you' => false]);

    actingAs($event->host)->put(route('host.events.wrap-up.update', $event), wrapUpInput(['recipients' => [$stranger->id]]));

    expect($stranger->refresh()->gets_thank_you)->toBeFalse();
});

it('saves who gets the thank-you right away and keeps showing that', function (): void {
    $event = overEvent();
    $stranger = EventParticipant::factory()->for(overEvent())->create(['gets_thank_you' => true]);
    [$chosen, $leftOut] = EventParticipant::factory()->count(2)->for($event)->create()->all();
    $url = route('host.events.wrap-up.recipients.update', $event);

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))->assertDontSee('is-chosen');
    actingAs(User::factory()->create())->putJson($url, ['recipients' => []])->assertForbidden();
    actingAs($event->host)->putJson($url, ['recipients' => [$chosen->id]])->assertNoContent();

    expect($chosen->refresh()->gets_thank_you)->toBeTrue()
        ->and($leftOut->refresh()->gets_thank_you)->toBeFalse()
        ->and($stranger->refresh()->gets_thank_you)->toBeTrue()
        ->and($event->results()->sole()->recipients_chosen_at)->not->toBeNull()
        ->and($event->results()->sole()->published_at)->toBeNull();

    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))
        ->assertSeeText('Your thank-you goes to 1 person')
        ->assertSee('wrap-up__recipients is-chosen');
});

it('saves a smaller copy of a photo and removes it again', function (): void {
    Storage::fake('public');
    $event = overEvent();

    actingAs($event->host)
        ->postJson(route('host.events.wrap-up.photos.store', $event), ['photos' => [UploadedFile::fake()->image('beach.png', 3000, 1500)]])
        ->assertCreated()
        ->assertJsonStructure(['html']);

    $photo = $event->photos()->sole();
    $size = fn (?string $path): array|false => getimagesizefromstring((string) Storage::disk('public')->get((string) $path));
    expect($size($photo->original_path))->toMatchArray([0 => 2400, 1 => 1200, 'mime' => 'image/jpeg'])
        ->and($size($photo->path))->toMatchArray([0 => 1800, 1 => 1200])
        ->and($photo->crop)->toBe(['x' => 0.125, 'y' => 0, 'width' => 0.75]);

    $other = overEvent();
    actingAs($other->host)->deleteJson(route('host.events.wrap-up.photos.destroy', [$other, $photo]))->assertNotFound();

    actingAs($event->host)->deleteJson(route('host.events.wrap-up.photos.destroy', [$event, $photo]))->assertNoContent();
    Storage::disk('public')->assertMissing([$photo->path, $photo->original_path]);
    expect($event->photos()->exists())->toBeFalse();
});

it('shows the part of a photo the host chose, and can choose again and make it the cover', function (): void {
    Storage::fake('public');
    $event = overEvent();
    $other = overEvent();

    actingAs($event->host)->postJson(route('host.events.wrap-up.photos.store', $event), ['photos' => [UploadedFile::fake()->image('first.png', 300, 200)]]);
    actingAs($event->host)->postJson(route('host.events.wrap-up.photos.store', $event), [
        'photos' => [UploadedFile::fake()->image('beach.png', 1200, 1200)],
        'crops' => [['x' => 0.5, 'y' => 0, 'width' => 0.5]],
    ])->assertCreated();

    [$cover, $photo] = $event->photos()->get()->all();
    $first = $photo->path;
    expect(getimagesizefromstring((string) Storage::disk('public')->get($first)))->toMatchArray([0 => 600, 1 => 400])
        ->and($photo->crop)->toBe(['x' => 0.5, 'y' => 0, 'width' => 0.5]);

    actingAs($event->host)
        ->putJson(route('host.events.wrap-up.photos.update', [$event, $photo]), ['crop' => ['x' => 0, 'y' => 0.5, 'width' => 1], 'cover' => true])
        ->assertOk()
        ->assertJsonStructure(['html']);

    $photo->refresh();
    expect(getimagesizefromstring((string) Storage::disk('public')->get($photo->path)))->toMatchArray([0 => 1200, 1 => 800])
        ->and($photo->crop)->toBe(['x' => 0, 'y' => 0.3333, 'width' => 1])
        ->and($event->photos()->pluck('event_result_images.id')->all())->toBe([$photo->id, $cover->id]);
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists((string) $photo->original_path);

    actingAs($other->host)->putJson(route('host.events.wrap-up.photos.update', [$other, $photo]), ['crop' => ['x' => 0, 'y' => 0, 'width' => 1]])->assertNotFound();
    actingAs($event->host)->putJson(route('host.events.wrap-up.photos.update', [$event, $photo]), ['crop' => ['x' => 2, 'y' => 0, 'width' => 0]])
        ->assertJsonValidationErrors(['crop.x', 'crop.width']);
});

it('removes all photos of this event at once', function (): void {
    Storage::fake('public');
    $event = overEvent();
    $result = $event->results()->create();
    foreach (['a.jpg', 'b.jpg'] as $position => $path) {
        Storage::disk('public')->put($path, 'photo');
        $result->images()->create(['path' => $path, 'position' => $position]);
    }
    $other = overEvent()->results()->create()->images()->create(['path' => 'other.jpg', 'position' => 0]);

    actingAs($event->host)->deleteJson(route('host.events.wrap-up.photos.destroy-all', $event))->assertNoContent();

    Storage::disk('public')->assertMissing(['a.jpg', 'b.jpg']);
    expect($event->photos()->exists())->toBeFalse()
        ->and($other->fresh())->not->toBeNull();
});

it('puts the chosen cover first', function (): void {
    $event = overEvent();
    $result = $event->results()->create();
    [$first, $second, $third] = array_map(fn (int $position): int => $result->images()->create(['path' => "{$position}.jpg", 'position' => $position])->id, range(0, 2));

    actingAs($event->host)->put(route('host.events.wrap-up.update', $event), ['action' => 'draft', 'cover' => $third])->assertSessionHasNoErrors();

    expect($event->photos()->pluck('event_result_images.id')->all())->toBe([$third, $first, $second]);
});

it('refuses other files and more than 20 photos', function (): void {
    Storage::fake('public');
    $event = overEvent();
    $url = route('host.events.wrap-up.photos.store', $event);

    actingAs($event->host)->postJson($url, ['photos' => [UploadedFile::fake()->create('notes.pdf', 10)]])->assertJsonValidationErrors('photos.0');

    $result = $event->results()->create();
    foreach (range(0, 19) as $position) {
        $result->images()->create(['path' => "{$position}.jpg", 'position' => $position]);
    }

    actingAs($event->host)->postJson($url, ['photos' => [UploadedFile::fake()->image('beach.jpg')]])->assertJsonValidationErrors(['photos' => 'up to 20 photos']);
    actingAs($event->host)->get(route('host.events.wrap-up.edit', $event))->assertSee('You have 20 photos, the maximum.');
});
