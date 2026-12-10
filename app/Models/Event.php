<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property Carbon $starts_at
 * @property Carbon|null $ends_at
 * @property-read User $host
 * @property-read string|null $image_url
 */
#[Fillable([
    'host_id', 'title', 'goal', 'impact', 'location',
    'starts_at', 'ends_at', 'image_path', 'status',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * @return HasMany<EventParticipant, $this>
     */
    public function participants(): HasMany
    {
        return $this->hasMany(EventParticipant::class);
    }

    /**
     * Only these participants get the thank-you.
     *
     * @param  array<mixed>  $ids
     */
    public function chooseRecipients(array $ids): void
    {
        $this->participants()->whereKey($ids)->update(['gets_thank_you' => true]);
        $this->participants()->whereKeyNot($ids)->update(['gets_thank_you' => false]);
    }

    /**
     * @return HasOne<EventResult, $this>
     */
    public function results(): HasOne
    {
        return $this->hasOne(EventResult::class);
    }

    /**
     * @return HasManyThrough<EventResultImage, EventResult, $this>
     */
    public function photos(): HasManyThrough
    {
        return $this->hasManyThrough(EventResultImage::class, EventResult::class)->orderBy('position');
    }

    /**
     * @return HasMany<Donation, $this>
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function hasStarted(): bool
    {
        return $this->status === 'ended' || ($this->status === 'published' && $this->starts_at->isPast());
    }

    public function isOngoing(): bool
    {
        return $this->status === 'published' && $this->starts_at->isPast() && $this->ends_at?->isFuture();
    }

    /**
     * Approved events that have not started yet, the soonest first.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('status', 'published')->where('starts_at', '>', now())->oldest('starts_at');
    }

    /**
     * Events still waiting for support that have not started yet, the soonest first.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function awaitingReview(Builder $query): void
    {
        $query->where('status', 'review')->where('starts_at', '>=', now())->oldest('starts_at');
    }

    /**
     * Null when there is no photo or its file is gone, so the page can show another one.
     *
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => match (true) {
            blank($this->image_path) => null,
            Str::isUrl($this->image_path) => $this->image_path,
            Storage::disk('public')->exists($this->image_path) => Storage::disk('public')->url($this->image_path),
            default => null,
        });
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }
}
