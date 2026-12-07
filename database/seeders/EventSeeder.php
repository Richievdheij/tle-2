<?php
# source: Claude
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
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
        $now = now();

        $events = [
            [
                'title' => 'Beach cleanup Hoek van Holland',
                'goal' => 'Remove litter and plastic waste from the beach and dunes before it washes into the North Sea.',
                'impact' => 'A cleaner coastline, less plastic entering the ocean and a safer habitat for birds and marine life.',
                'location' => 'Strandweg, Hoek van Holland',
                'starts_at' => '2026-12-06 10:00:00',
                'ends_at' => '2026-12-06 13:00:00',
                'image_path' => 'https://rotterdampartners-rp-website-p01.s3.eu-central-1.amazonaws.com/small_Luchtfoto_Hoek_van_Holland_Guido_Pijper_e75d0a6679.webp',
                'status' => 'published',
            ],
            [
                'title' => 'Collection drive Rotterdam city center',
                'goal' => 'Collect street litter and sort it for recycling before it ends up in the Maas and, eventually, the sea.',
                'impact' => 'Less waste in the canals and river, and more material that is correctly recycled.',
                'location' => 'City center, Rotterdam',
                'starts_at' => '2026-12-06 10:00:00',
                'ends_at' => '2026-12-06 13:00:00',
                'image_path' => "https://rotterdampartners-rp-website-p01.s3.eu-central-1.amazonaws.com/Wijnhaven_in_Rotterdam_header_image_b0d84a3eda.webp",
                'status' => 'published',
            ],
            [
                'title' => 'Cleanup Amsterdam',
                'goal' => 'Clean up litter and illegal dumping around the city center and along the waterways.',
                'impact' => 'Cleaner streets and canals, and less plastic reaching the IJ and the North Sea.',
                'location' => 'City center, Amsterdam',
                'starts_at' => '2026-12-10 10:00:00',
                'ends_at' => '2026-12-10 13:00:00',
                'image_path' => "https://dynamic-media.tacdn.com/media/photo-o/34/27/c4/a7/caption.jpg?f=webp&w=1000&h=700",
                'status' => 'published',
            ],
            [
                'title' => 'River plastic patrol Maas',
                'goal' => 'Collect floating and shoreline plastic along the Maas to stop it before it reaches the ocean.',
                'impact' => 'Fewer microplastics in the river system and a measurable drop in plastic reaching the sea.',
                'location' => 'Maaskade, Rotterdam',
                'starts_at' => '2026-12-13 09:30:00',
                'ends_at' => '2026-12-13 12:30:00',
                'image_path' => "https://images.pubble.cloud/worker/jpg/quick/1920/20395/d9f3425a/content/2020/9/757de605-696c-4334-b064-3b1fb2a9e82d",
                'status' => 'published',
            ],
            [
                'title' => 'Dune and beach cleanup Zandvoort',
                'goal' => 'Pick up litter along the beach and in the dunes, and register what we find for research.',
                'impact' => 'A cleaner beach and data that helps identify the main sources of coastal litter.',
                'location' => 'Boulevard Barnaart, Zandvoort',
                'starts_at' => '2026-12-20 10:00:00',
                'ends_at' => null,
                'image_path' => null,
                'status' => 'published',
            ],
            [
                'title' => 'Harbour cleanup Scheveningen (concept)',
                'goal' => 'Clean up the harbour edges and piers.',
                'impact' => 'Less waste in the harbour basin and the surrounding sea.',
                'location' => 'Westduinweg, Scheveningen',
                'starts_at' => '2027-01-17 10:00:00',
                'ends_at' => '2027-01-17 13:00:00',
                'image_path' => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQsUz2f-aFrcwfk3XO5P6oSJz5v4tflU_FjPTXx8NZvHJVVMu6maxk9rbw&s=10",
                'status' => 'draft',
            ],
        ];

        DB::table('events')->insert(
            array_map(
                static fn (array $event): array => $event + [
                        'host_id' => $host->id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                $events,
            ),
        );
    }
}
