<?php

namespace Database\Seeders;

use App\Enums\Role;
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
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => '12345678', 'email_verified_at' => now(), 'born_date' => '2000-01-01', 'role' => Role::Admin],
        );

        $this->call(BlockSeeder::class);
        $this->call(PlaceSeeder::class);
    }
}
