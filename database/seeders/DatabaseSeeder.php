<?php

namespace Database\Seeders;

<<<<<<< HEAD
use App\Models\Event;
=======
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

<<<<<<< HEAD
     
=======
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
    }
}
