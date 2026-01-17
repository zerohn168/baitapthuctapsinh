<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateDemoUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Customer users
        User::firstOrCreate(
            ['email' => 'customer1@example.com'],
            [
                'name' => 'Customer 1',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer2@example.com'],
            [
                'name' => 'Customer 2',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );
    }
}
