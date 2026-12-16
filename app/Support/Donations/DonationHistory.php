<?php

declare(strict_types=1);

namespace App\Support\Donations;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

final readonly class DonationHistory
{
    public function __construct(private User $user) {}

    /** @return HasMany<Donation, User> */
    public function recorded(): HasMany
    {
        return $this->user->donations()
            ->whereIn('status', Donation::RECORDED)
            ->whereNotNull('created_at');
    }

    /** @return list<int> */
    public function years(): array
    {
        $values = $this->recorded()->selectRaw('distinct substr(created_at, 1, 4) as donation_year')
            ->orderByDesc('donation_year')->pluck('donation_year');
        $years = [];
        foreach ($values as $value) {
            if (is_numeric($value)) {
                $years[] = (int) $value;
            }
        }

        return $years;
    }

    /** @return HasMany<Donation, User> */
    public function year(int $year): HasMany
    {
        return $this->recorded()->whereYear('created_at', $year)->latest()->orderByDesc('id');
    }

    /**
     * @param  Collection<int, Donation>  $gifts
     * @return array{paid: string, simulated: string}
     */
    public static function totals(Collection $gifts): array
    {
        $paid = $simulated = 0;
        foreach ($gifts as $gift) {
            if ($gift->status === 'paid') {
                $paid += $gift->cents();
            } elseif ($gift->status === 'simulated') {
                $simulated += $gift->cents();
            }
        }

        return ['paid' => Donation::euros($paid), 'simulated' => Donation::euros($simulated)];
    }
}
