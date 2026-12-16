<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\PersonName;
use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'event_id', 'subscription_id',
    'donor_name', 'donor_email', 'amount',
    'is_anonymous', 'status',
])]
class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory;

    public const array RECORDED = ['paid', 'simulated'];

    public function cents(): int
    {
        return (int) str_replace('.', '', (string) $this->amount);
    }

    public static function euros(int $cents): string
    {
        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }

    public static function campaign(int $id): Event
    {
        return Event::query()->where('status', 'ended')
            ->whereHas('results', fn ($query) => $query->whereNotNull('published_at')->where('donations_open', true))
            ->findOrFail($id);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<Subscription, $this>
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'donor_name' => PersonName::class,
        ];
    }
}
