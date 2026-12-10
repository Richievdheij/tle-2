<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EventSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Events in every state: test@example.com hosts an empty, a half-full and a full event, one that is
     * running, one that ended, one in review and one rejected. admin@example.com hosts a running event to wrap up.
     * Other hosts fill the events page and the review queue.
     */
    public function run(): void
    {
        if (Event::query()->exists()) {
            return;
        }

        $test = User::query()->where('email', 'test@example.com')->sole();
        $sanne = User::query()->where('email', 'sanne@example.com')->sole();
        $mo = User::query()->where('email', 'mo@example.com')->sole();
        $lotte = User::query()->where('email', 'lotte@example.com')->sole();
        $admin = User::query()->where('email', 'admin@example.com')->sole();

        $this->event($admin, 'Harbour cleanup Scheveningen', 'Dr. Lelykade, Scheveningen', now()->subHours(2)->startOfHour(), 'published', capacity: 30, participants: 18);
        $this->event($admin, 'Beach cleanup Kijkduin', 'Deltaplein, Kijkduin', $this->day(13), 'published', capacity: 25, participants: 9);

        $this->event($test, 'Beach cleanup Scheveningen', 'Noordboulevard, Scheveningen', $this->day(5), 'published', capacity: 20, participants: 0);
        $this->event($test, 'Park cleanup Zuiderpark', 'Zuiderpark, The Hague', $this->day(9), 'published', capacity: 20, participants: 10);
        $this->event($test, 'River cleanup Maasoever', 'Maasoever, Rotterdam', $this->day(12), 'published', capacity: 15, participants: 15);
        $this->event($test, 'Canal cleanup Delft', 'Oude Delft, Delft', now()->subHour()->startOfHour(), 'published', capacity: 25, participants: 12, tag: 'Collection Drive');
        $this->event($test, 'Dune cleanup Hoek van Holland', 'Strandweg, Hoek van Holland', now()->previous('Saturday')->setTime(10, 0), 'ended');
        $this->event($test, 'Harbour cleanup Vlaardingen', 'Koningin Wilhelminahaven, Vlaardingen', $this->day(20), 'review', capacity: 30);
        $this->event($test, 'Night cleanup Malieveld', 'Malieveld, The Hague', $this->day(14), 'rejected');

        $joined = $this->event($sanne, 'Forest cleanup Kralingse Bos', 'Kralingse Bos, Rotterdam', $this->day(7), 'published', capacity: 30, participants: 14);
        $joined->signUp($test->name, $test->email, showName: true, user: $test);
        $this->event($mo, 'Plastic collection drive Utrecht', 'Neude, Utrecht', $this->day(4), 'published', capacity: 10, participants: 10, tag: 'Collection Drive');
        $this->event($lotte, 'Beach cleanup Katwijk', 'Boulevard, Katwijk', $this->day(10), 'published', participants: 6);
        $this->event($mo, 'Riverbank cleanup Nijmegen', 'Waalkade, Nijmegen', $this->day(16), 'published', capacity: 25);
        $this->event($lotte, 'Lake cleanup Kralingse Plas', 'Kralingse Plas, Rotterdam', $this->day(18), 'published', capacity: 20);

        $this->event($sanne, 'Beach cleanup Zandvoort', 'Boulevard Paulus Loot, Zandvoort', $this->day(6), 'review', capacity: 40);
        $this->event($mo, 'Canal cleanup Leiden', 'Rapenburg, Leiden', $this->day(8), 'review');
        $this->event($lotte, 'Collection drive Amsterdam-Noord', 'NDSM-plein, Amsterdam', $this->day(11), 'review', capacity: 15, tag: 'Collection Drive');
        $this->event($sanne, 'Dune cleanup Wassenaar', 'Wassenaarse Slag, Wassenaar', $this->day(21), 'review', capacity: 20);
        $this->event($mo, 'Park cleanup Vondelpark', 'Vondelpark, Amsterdam', now()->subDays(3)->setTime(10, 0), 'review');
    }

    private function day(int $days): Carbon
    {
        return now()->addDays($days)->setTime(10, 0);
    }

    /**
     * One event with its tag and, when given, that many participants; every fourth joins anonymously.
     */
    private function event(
        User $host,
        string $title,
        string $location,
        Carbon $startsAt,
        string $status,
        ?int $capacity = null,
        int $participants = 0,
        string $tag = 'Cleanup',
    ): Event {
        $event = Event::factory()->for($host, 'host')->create([
            'title' => $title,
            'goal' => 'Clear the area of litter and plastic before it reaches the water.',
            'impact' => 'A cleaner place for everyone, and less plastic flowing into the sea.',
            'location' => $location,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
            'capacity' => $capacity,
            'status' => $status,
        ]);

        $event->tags()->attach(Tag::query()->where('name', $tag)->sole());

        EventParticipant::factory()
            ->count($participants)
            ->for($event)
            ->state(new Sequence(fn (Sequence $sequence): array => ['show_name' => $sequence->index % 4 !== 3]))
            ->create();

        return $event;
    }
}
