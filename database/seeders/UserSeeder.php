<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Alumni Pertama',
            'email' => 'alumni1@example.com',
            'password' => Hash::make('password'),
            'role' => 'alumni',
        ]);

        User::create([
            'name' => 'Alumni Kedua',
            'email' => 'alumni2@example.com',
            'password' => Hash::make('password'),
            'role' => 'alumni',
        ]);

        User::factory(10)->create(); // Buat 10 user random (bisa alumni atau admin)
    }
}