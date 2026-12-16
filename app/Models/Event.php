<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ParticipantStatus;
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
 * @property int|null $capacity
 * @property-read User $host
 * @property-read string|null $image_url
 */
#[Fillable([
    'host_id', 'title', 'goal', 'impact', 'location',
    'starts_at', 'ends_at', 'capacity', 'image_path', 'status',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    private const int SPOTS_SHOWN_FROM_PERCENT = 40;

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

    /**
     * Signs someone up, or signs them up again after they cancelled.
     */
    public function signUp(string $name, string $email, bool $showName, ?User $user = null): EventParticipant
    {
        return $this->participants()->updateOrCreate(['email' => $email], [
            'user_id' => $user?->id,
            'name' => $name,
            'status' => ParticipantStatus::Registered,
            'show_name' => $showName,
            'cancelled_at' => null,
        ]);
    }

    /**
     * Whether this email is signed up and has not cancelled.
     */
    public function hasParticipant(string $email): bool
    {
        return $this->participants->contains(
            fn (EventParticipant $participant): bool => $participant->email === $email && $participant->status->tookPart(),
        );
    }

    /**
     * Everyone who is signed up and has not cancelled.
     */
    public function participantCount(): int
    {
        return $this->participants->filter(fn (EventParticipant $participant): bool => $participant->status->tookPart())->count();
    }

    public function isFull(): bool
    {
        return $this->capacity !== null && $this->participantCount() >= $this->capacity;
    }

    /**
     * How many more people can join; null when there is no limit.
     */
    public function spotsLeft(): ?int
    {
        return $this->capacity === null ? null : max(0, $this->capacity - $this->participantCount());
    }

    /**
     * Whether visitors see how full the event is. A mostly empty event puts people off, so only from 40%.
     */
    public function showsSpots(): bool
    {
        return $this->capacity !== null && $this->participantCount() * 100 >= $this->capacity * self::SPOTS_SHOWN_FROM_PERCENT;
    }

    /**
     * How long the event takes, such as "1 hr 30 min"; null without an end time.
     */
    public function duration(): ?string
    {
        if (! $this->ends_at?->gt($this->starts_at)) {
            return null;
        }

        $minutes = (int) $this->starts_at->diffInMinutes($this->ends_at);

        return implode(' ', array_filter([
            $minutes >= 60 ? intdiv($minutes, 60).' hr' : null,
            $minutes % 60 > 0 ? ($minutes % 60).' min' : null,
        ]));
    }

    public function isComingUp(): bool
    {
        return $this->status === 'published' && $this->starts_at->isFuture();
    }

    /**
     * Sign-up is open while the event is published, has not started and still has room.
     */
    public function isOpenForSignUp(): bool
    {
        return $this->isComingUp() && ! $this->isFull();
    }

    /**
     * The status as people read it, with the tone and icon of its tag. Only the host can wrap up an ended event.
     *
     * @return array{label: string, tone: string, icon: string|null}
     */
    public function statusTag(bool $isHost = false): array
    {
        [$label, $tone, $icon] = match (true) {
            $this->status === 'review' => ['In review', 'warning', 'spinner'],
            $this->status === 'rejected' => ['Rejected', 'error', 'close'],
            $this->status === 'ended' => ['Completed', 'success', 'check'],
            $this->isOngoing() => ['Going on now', 'accent', 'clock'],
            $this->status === 'published' && $this->starts_at->isPast() => $isHost ? ['Ready to wrap up', 'strong', 'edit'] : ['Ended', 'strong', null],
            $this->status === 'published' => ['Coming up', 'info', 'calendar'],
            default => [ucfirst($this->status), 'neutral', null],
        };

        return ['label' => $label, 'tone' => $tone, 'icon' => $icon];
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
     * The event to invite people to after this one: the host's own next one, or else the soonest one of anybody.
     */
    public function nextEvent(): ?self
    {
        $others = self::query()->upcoming()->whereKeyNot($this->id);

        return (clone $others)->whereBelongsTo($this->host, 'host')->first() ?? $others->first();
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
            'capacity' => 'integer',
        ];
    }
}
