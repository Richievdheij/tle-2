<?php

declare(strict_types=1);

namespace App\Support\Faker\Events;

class EventName
{
    public function eventName(string $type, string $place): string
    {
        $adjectives = ['Annual', 'Community', 'Spring', 'Summer', 'Winter'];

        return sprintf(
            '%s %s in %s',
            $adjectives[random_int(0, count($adjectives) - 1)],
            $type,
            $place,
        );
    }
}
