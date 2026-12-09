<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ParticipantStatus;
use Database\Factories\EventParticipantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property ParticipantStatus $status
 */
#[Fillable(['event_id', 'user_id', 'name', 'email', 'status', 'show_name', 'gets_thank_you'])]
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

    protected function casts(): array
    {
        return [
            'status' => ParticipantStatus::class,
            'show_name' => 'boolean',
            'gets_thank_you' => 'boolean',
        ];
    }
}
