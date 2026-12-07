<?php
// Tag seeder made with claude
namespace Database\Seeders;

use App\Models\Event;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = collect(['Collection Drive', 'Cleanup'])
            ->map(fn (string $name) => Tag::firstOrCreate(['name' => $name]));

        Event::all()->each(function (Event $event) use ($tags) {
            $event->tags()->syncWithoutDetaching([
                $tags->random()->id,
            ]);
        });
    }
}
