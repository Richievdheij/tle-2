<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property list<array{name: string|null, type: string, amount: float|int|string|null}>|null $own_results
 * @property Carbon|null $recipients_chosen_at
 * @property Carbon|null $published_at
 */
#[Fillable(['event_id', 'summary', 'message', 'own_results', 'donations_open', 'recipients_chosen_at', 'published_at'])]
class EventResult extends Model
{
    public const int MAX_SUMMARY = 300;

    public const int MAX_MESSAGE = 2000;

    public const int MAX_PHOTOS = 20;

    public const int MAX_OWN_RESULTS = 2;

    public const int MAX_NAME = 50;

    protected $attributes = ['donations_open' => true];

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return HasMany<EventResultImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(EventResultImage::class)->orderBy('position');
    }

    /**
     * The cover is the first photo. An id that is not one of its photos changes nothing.
     */
    public function chooseCover(int $imageId): void
    {
        $this->images()->get()
            ->sortBy(fn (EventResultImage $image): bool => $image->id !== $imageId)
            ->values()
            ->each(fn (EventResultImage $image, int $position): bool => $image->update(['position' => $position]));
    }

    /**
     * Publishes the results if nobody did yet, in one update: of two requests at the same moment only one gets true.
     */
    public function publishOnce(): bool
    {
        $isFirst = self::query()->whereKey($this->getKey())->whereNull('published_at')->update(['published_at' => now()]) === 1;

        $this->refresh();

        return $isFirst;
    }

    protected function casts(): array
    {
        return [
            'own_results' => 'array',
            'donations_open' => 'boolean',
            'recipients_chosen_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }
}
