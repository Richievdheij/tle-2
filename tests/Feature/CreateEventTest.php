<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function eventInput(array $overrides = []): array
{
    return [
        'title' => 'Beach clean-up',
        'location' => 'Beach Amsterdam',
        'date' => now()->addWeek()->format('Y-m-d'),
        'starts_at' => '10:00',
        'ends_at' => '13:00',
        'img_link' => UploadedFile::fake()->image('beach.jpg'),
        'goal' => 'Collect 20 kg of plastic waste',
        'impact' => 'Cleaner oceans.',
        ...$overrides,
    ];
}

it('asks a guest to log in before creating an event', function (): void {
    get(route('host.events.create'))->assertRedirect(route('login'));
    post(route('host.events.store'), eventInput())->assertRedirect(route('login'));

    expect(Event::query()->count())->toBe(0);
});

it('saves the event in review with its host, tags and cover image', function (): void {
    Storage::fake('public');
    $host = User::factory()->create();
    $tags = Tag::factory()->count(2)->create();

    actingAs($host)->post(route('host.events.store'), eventInput(['tags' => $tags->modelKeys()]))
        ->assertRedirect(route('host.events.submitted'));

    $event = Event::query()->sole();
    expect($event->status)->toBe('review')
        ->and($event->host_id)->toBe($host->id)
        ->and($event->starts_at->format('H:i'))->toBe('10:00')
        ->and($event->tags()->pluck('tags.id')->all())->toEqualCanonicalizing($tags->modelKeys());
    Storage::disk('public')->assertExists((string) $event->image_path);
});

it('saves an event without a cover image', function (): void {
    actingAs(User::factory()->create())->post(route('host.events.store'), eventInput(['img_link' => null]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('host.events.submitted'));

    expect(Event::query()->sole()->image_path)->toBeNull();
});

it('refuses an event in the past or one that ends before it starts', function (): void {
    actingAs(User::factory()->create())->post(route('host.events.store'), eventInput([
        'date' => now()->subDay()->format('Y-m-d'),
        'ends_at' => '09:00',
        'tags' => [999],
    ]))->assertSessionHasErrors(['date', 'ends_at', 'tags.0']);

    expect(Event::query()->count())->toBe(0);
});
