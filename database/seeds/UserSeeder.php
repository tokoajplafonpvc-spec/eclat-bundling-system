<?php

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@eclat.local',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Analyst',
            'email' => 'analyst@eclat.local',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'analyst',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Viewer',
            'email' => 'viewer@eclat.local',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'viewer',
            'is_active' => true,
        ]);
    }
}
