<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * One account per role, all with the password "password", plus a few other hosts.
     */
    public function run(): void
    {
        $this->account('test@example.com', 'Test', 'User', 'supporter');
        $this->account('support@example.com', 'John', 'Doe', 'support');
        $this->account('admin@example.com', 'Ada', 'Admin', 'admin');

        $this->account('sanne@example.com', 'Sanne', 'de Boer', 'supporter');
        $this->account('mo@example.com', 'Mo', 'El Amrani', 'supporter');
        $this->account('lotte@example.com', 'Lotte', 'Visser', 'supporter');
    }

    /**
     * Only creates the account when the email is free, so seeding twice is safe.
     */
    private function account(string $email, string $firstName, string $lastName, string $role): void
    {
        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        User::factory()->create([
            'role' => $role,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
        ]);
    }
}
