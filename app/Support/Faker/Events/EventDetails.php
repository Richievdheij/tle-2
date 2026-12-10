<?php

declare(strict_types=1);

namespace App\Support\Faker\Events;

class EventDetails
{
    /**
     * @return list<array{type: string, place: string, goal: string, impact: string, location: string}>
     */
    public function all(): array
    {
        return [
            [
                'type' => 'Beach Clean-up',
                'place' => 'Hoek van Holland',
                'goal' => 'Remove litter and plastic waste from the beach and dunes.',
                'impact' => 'A cleaner coastline and a safer habitat for marine life.',
                'location' => 'Strandweg, Hoek van Holland',
            ],
            [
                'type' => 'Forest Clean-up',
                'place' => 'Rotterdam',
                'goal' => 'Collect litter and improve walking paths in the forest.',
                'impact' => 'A cleaner forest for visitors and wildlife.',
                'location' => 'Kralingse Bos, Rotterdam',
            ],
            [
                'type' => 'River Clean-up',
                'place' => 'Rotterdam',
                'goal' => 'Remove waste from the banks of the river.',
                'impact' => 'Less pollution in the water and a healthier habitat for birds and fish.',
                'location' => 'Maasoever, Rotterdam',
            ],
            [
                'type' => 'Park Clean-up',
                'place' => 'The Hague',
                'goal' => 'Clean up litter and plant flowers in the neighborhood park.',
                'impact' => 'A greener park that attracts pollinators and brings residents together.',
                'location' => 'Zuiderpark, The Hague',
            ],
        ];
    }

    /**
     * @return array{type: string, place: string, goal: string, impact: string, location: string}
     */
    public function generate(): array
    {
        $all = $this->all();

        return $all[random_int(0, count($all) - 1)];
    }
}
