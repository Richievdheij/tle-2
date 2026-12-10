<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Donation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donor_name' => fake()->name(),
            'donor_email' => fake()->unique()->safeEmail(),
            'amount' => fake()->randomElement([10, 20, 25, 50, 100]),
            'is_anonymous' => false,
            'status' => 'paid',
        ];
    }
}
