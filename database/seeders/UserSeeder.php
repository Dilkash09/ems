<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Organiser users
        DB::table('users')->insert([
            [
                'name' => 'Event Organiser 1',
                'email' => 'organiser1@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'organiser',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Event Organiser 2',
                'email' => 'organiser2@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'organiser',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create some Attendee users for testing
        for ($i = 1; $i <= 5; $i++) {
            DB::table('users')->insert([
                'name' => 'Attendee ' . $i,
                'email' => 'attendee' . $i . '@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'attendee',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}