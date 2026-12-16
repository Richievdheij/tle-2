<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\PersonName;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $role
 * @property string $first_name
 * @property string $last_name
 * @property-read string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read DatabaseNotificationCollection<int, DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 *
 * @method static UserFactory factory($count = null, $state = [])
 * @method static Builder<static>|User newModelQuery()
 * @method static Builder<static>|User newQuery()
 * @method static Builder<static>|User query()
 * @method static Builder<static>|User whereCreatedAt($value)
 * @method static Builder<static>|User whereEmail($value)
 * @method static Builder<static>|User whereEmailVerifiedAt($value)
 * @method static Builder<static>|User whereFirstName($value)
 * @method static Builder<static>|User whereId($value)
 * @method static Builder<static>|User whereLastName($value)
 * @method static Builder<static>|User wherePassword($value)
 * @method static Builder<static>|User whereRememberToken($value)
 * @method static Builder<static>|User whereRole($value)
 * @method static Builder<static>|User whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 *
 * Email verification is one line away: remove the `//` before `implements` on
 * the class line below. Registration then mails a verification link, and the
 * `verified` middleware keeps the dashboard closed until it has been followed.
 */
#[Fillable(['first_name', 'last_name', 'email', 'password', 'billing_address', 'city', 'zip_code', 'country'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable // implements \Illuminate\Contracts\Auth\MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** @return HasMany<Donation, $this> */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** @return HasMany<Subscription, $this> */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /** @return HasMany<EventParticipant, $this> */
    public function participations(): HasMany
    {
        return $this->hasMany(EventParticipant::class);
    }

    /** @return Builder<self> */
    public static function donors(string $search): Builder
    {
        $query = User::query()->where(function (Builder $query): void {
            $query->has('donations')->orHas('subscriptions');
        });

        foreach (array_filter(explode(' ', $search), fn (string $term): bool => $term !== '') as $term) {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
            $query->whereRaw("(first_name LIKE ? ESCAPE '!' OR last_name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!')", [$pattern, $pattern, $pattern]);
        }

        return $query->withCount('donations')->orderBy('last_name')->orderBy('id');
    }

    public function deleteAccount(): void
    {
        $this->getConnection()->transaction(function (): void {
            $this->donations()->where('status', 'simulated')->delete();
            $this->subscriptions()->whereNotNull('next_simulation_on')->delete();
            $this->delete();
        });
    }

    /**
     * The full name, for display.
     *
     * @return Attribute<string, never>
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn (): string => trim("{$this->first_name} {$this->last_name}"));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'first_name' => PersonName::class,
            'last_name' => PersonName::class,
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
