<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ParticipantStatus;
use App\Models\Event;
use App\Models\EventParticipant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventParticipant>
 */
class EventParticipantFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => fake()->firstName().' '.fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'status' => ParticipantStatus::Registered,
            'show_name' => true,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(['status' => ParticipantStatus::Cancelled, 'cancelled_at' => now()]);
    }

    public function noShow(): static
    {
        return $this->state(['status' => ParticipantStatus::NoShow]);
    }
}
