<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
        ]);

        // Create Rimsha user
        \App\Models\User::updateOrCreate(
            ['email' => 'rimsha@gmail.com'],
            ['name' => 'Rimsha', 'password' => bcrypt('12345678')]
        );
    }
}
