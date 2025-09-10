<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // password = "password"
            'role' => 'admin',
        ]);

        // Staff
        User::create([
            'name' => 'Staff Gudang',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'), // password = "password"
            'role' => 'staff',
        ]);
    }
}
