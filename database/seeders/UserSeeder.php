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
        // Create a test admin user
        User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'bio' => 'Test admin user for the cafe review platform.',
            'is_profile_public' => true,
            'title' => 'Legend',
            'review_count' => 0,
        ]);

        // Create additional test users
        User::factory(10)->create();
    }
}