<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use App\Support\Faker\Events\EventDetails;
use App\Support\Faker\Events\EventImage;
use App\Support\Faker\Events\EventName;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $event = new EventDetails()->generate();
        $startsAt = Date::instance(
            fake()->dateTimeBetween('now', '+6 months')
        );

        return [
            'host_id' => User::factory(),
            'title' => new EventName()->eventName(
                $event['type'],
                $event['place'],
            ),
            'goal' => $event['goal'],
            'impact' => $event['impact'],
            'location' => $event['location'],
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(
                fake()->numberBetween(2, 5)
            ),
            'image_path' => new EventImage()->imagePath(),
            'status' => fake()->randomElement([
                'review',
                'accepted',
                'published',
                'ended',
            ]),
        ];
    }
}
