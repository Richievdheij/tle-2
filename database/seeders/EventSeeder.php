<?php

// source: Claude
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (DB::table('events')->exists()) {
            return;
        }

        $host = User::query()->first() ?? User::factory()->create();

        Event::factory()
            ->count(10)
            ->state(new Sequence(
                fn (Sequence $sequence): array => [
                    'status' => match ($sequence->index) {
                        0 => 'review',
                        1 => 'accepted',
                        2 => 'ended',
                        default => 'published',
                    },
                ]
            ))
            ->create([
                'host_id' => $host->id,
            ]);
    }
}
