<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\PersonName;
use App\Enums\ParticipantStatus;
use Database\Factories\EventParticipantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $name
 * @property string $email
 * @property bool $show_name
 * @property ParticipantStatus $status
 * @property-read string $public_name
 */
#[Fillable(['event_id', 'user_id', 'name', 'email', 'status', 'show_name', 'gets_thank_you', 'cancelled_at'])]
class EventParticipant extends Model
{
    /** @use HasFactory<EventParticipantFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The first name and the initial of the last name, without a title like "Dr.", so a public page never shows a full name.
     *
     * @return Attribute<string, never>
     */
    protected function publicName(): Attribute
    {
        return Attribute::get(function (): string {
            $words = array_values(array_filter(preg_split('/\s+/', trim($this->name)) ?: [], fn (string $word): bool => ! str_ends_with($word, '.')));
            $first = (string) array_shift($words);
            $last = array_pop($words);

            return $last === null ? $first : $first.' '.mb_strtoupper(mb_substr($last, 0, 1)).'.';
        });
    }

    protected function casts(): array
    {
        return [
            'name' => PersonName::class,
            'status' => ParticipantStatus::class,
            'show_name' => 'boolean',
            'gets_thank_you' => 'boolean',
        ];
    }
}
