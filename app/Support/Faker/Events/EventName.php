<?php

namespace App\Support\Faker\Events;

class EventName
{
    public function eventName(string $type, string $place): string
    {
        $adjectives = ['Annual', 'Community', 'Spring', 'Summer', 'Winter'];

        return sprintf(
            '%s %s in %s',
            fake()->randomElement($adjectives),
            $type,
            $place,
        );
    }
}
