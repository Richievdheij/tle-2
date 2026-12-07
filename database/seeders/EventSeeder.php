<?php
# source: Claude
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\EventFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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

        EventFactory::new()
            ->count(10)
            ->create([
                'host_id' => $host->id,
            ]);
    }
}
