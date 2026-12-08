<?php
// Tag seeder made with claude
namespace Database\Seeders;

use App\Models\Event;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Clean up',
            'Collection',
        ];

        foreach ($names as $name) {
            Tag::firstOrCreate(['name' => $name]);
        }

        // Tag::factory()->count(2)->create();
    }
}
