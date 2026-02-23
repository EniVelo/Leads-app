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
        // Call UserSeeder to create demo users with roles
        $this->call([
            UserSeeder::class,
        ]);

        // Uncomment below if you want to add more seeders in the future
        // $this->call([
        //     LeadSeeder::class,
        //     CustomerSeeder::class,
        // ]);
    }
}
