<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Sample Members (optional)
        User::create([
            'name' => 'Athala Wiksa Pradipta',
            'username' => 'athalasmk5',
            'password' => Hash::make('password123'),
            'role' => 'member',
            'group' => 'PKL SMKN 5 Surakarta',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi123',
            'password' => Hash::make('password123'),
            'role' => 'member',
            'group' => 'Karyawan IT',
            'is_active' => true,
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin credentials:');
        $this->command->info('Username: admin');
        $this->command->info('Password: admin123');
    }
}