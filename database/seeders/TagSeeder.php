<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * The tags the events page filters on.
     */
    public function run(): void
    {
        foreach (['Cleanup', 'Collection Drive'] as $name) {
            Tag::query()->firstOrCreate(['name' => $name]);
        }
    }
}
