<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name'  => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'  => 'admin',
        ]);

        // Create 10 regular users
        User::factory(10)->create(['role' => 'user']);
    }
}
