<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Manager Users
        User::create([
            'name' => 'John Manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.manager@example.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // Sales Agent Users
        User::create([
            'name' => 'Mike Agent',
            'email' => 'agent@example.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'Emma Wilson',
            'email' => 'emma.agent@example.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'David Brown',
            'email' => 'david.agent@example.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'Lisa Davis',
            'email' => 'lisa.agent@example.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'Tom Anderson',
            'email' => 'tom.agent@example.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
    }
}
