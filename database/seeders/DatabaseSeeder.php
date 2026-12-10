<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! User::query()->where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'first_name' => 'Test',
                'last_name' => 'User',
                'email' => 'test@example.com',
            ]);
        }

        if (! User::query()->where('email', 'support@example.com')->exists()) {
            User::factory()->create([
                'role' => 'support',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'support@example.com',
            ]);
        }

        $this->call([
            EventSeeder::class,
            EndedEventSeeder::class,
            TagSeeder::class,
        ]);
    }
}
