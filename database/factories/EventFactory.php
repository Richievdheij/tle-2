<?php

namespace Database\Factories;

use Carbon\Carbon;
use App\Models\Event;
use App\Support\Faker\Events\EventDetails;
use App\Support\Faker\Events\EventImage;
use App\Support\Faker\Events\EventName;
use Illuminate\Database\Eloquent\Factories\Factory;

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

        $event = (new EventDetails())->generate();
        $startsAt = Carbon::instance(
            fake()->dateTimeBetween('now', '+6 months')
        );

        return [
            'title' => (new EventName())->eventName(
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
            'image_path' => (new EventImage())->imagePath() ?? null,
            // 'status' => fake()->randomElement([
            //     'review',
            //     'accepted',
            //     'published',
            //     'ended',
            // ]),
        ];
    }
}
// Database query op alle statussen, ales behalve published? rest word published