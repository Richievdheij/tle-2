<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Event;
use App\Models\EventParticipant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EndedEventSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Turns the ended event of EventSeeder into a complete example with a published impact page.
     */
    public function run(): void
    {
        $event = Event::query()->where('status', 'ended')->first();

        if ($event === null || $event->participants()->exists()) {
            return;
        }

        $startsAt = now()->previous('Saturday')->setTime(10, 0);

        $event->update([
            'title' => 'Beach cleanup Hoek van Holland',
            'goal' => 'Remove litter and plastic waste from the beach and dunes.',
            'impact' => 'A cleaner coastline and a safer habitat for marine life.',
            'location' => 'Strandweg, Hoek van Holland',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
        ]);

        $event->results()->create([
            'summary' => 'On Saturday morning we cleared the beach at Hoek van Holland, from the dune path all the way to the water line, before the litter could wash into the North Sea.',
            'message' => "Wow. When I picked this spot I hoped ten of you would show up. Thirty-eight of you came, some with kids, one with a dog that found more bottles than I did.\n\nThank you for giving up your Saturday morning, and thank you to everyone who donated. Bring a friend next time!",
            'own_results' => [
                ['name' => 'bags of litter filled', 'type' => 'number', 'amount' => '42'],
                ['name' => 'of the litter was recycled', 'type' => 'percent', 'amount' => '85'],
            ],
            'published_at' => $startsAt->copy()->addDay(),
        ]);

        $joined = EventParticipant::factory()->count(38)->for($event)->create();
        EventParticipant::factory()->count(5)->for($event)->cancelled()->create();
        EventParticipant::factory()->count(3)->for($event)->noShow()->create();

        foreach ($joined->take(19) as $participant) {
            Donation::factory()->for($event)->create([
                'donor_name' => $participant->name,
                'donor_email' => $participant->email,
            ]);
        }

        Donation::factory()->count(12)->for($event)->create();
    }
}
