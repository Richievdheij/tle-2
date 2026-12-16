<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $amount
 * @property Carbon|null $next_simulation_on
 */
#[Fillable(['user_id', 'amount', 'frequency', 'status', 'next_simulation_on'])]
class Subscription extends Model
{
    /** Each plan has its own error bag, so an error shows only at the plan that was changed. */
    public function errorBag(): string
    {
        return 'plan-'.$this->id;
    }

    /** @return HasMany<SubscriptionChange, $this> */
    public function changes(): HasMany
    {
        return $this->hasMany(SubscriptionChange::class)->latest('id');
    }

    /** @return HasMany<Donation, $this> */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** @return Builder<self> */
    public static function due(): Builder
    {
        return self::query()->where('status', 'active')->where('frequency', 'monthly')
            ->where('next_simulation_on', '<=', today()->toDateString());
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
        return ['amount' => 'decimal:2', 'next_simulation_on' => 'date'];
    }
}
