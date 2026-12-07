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
        // Membuat akun Pemilik (Owner)
        User::create([
            'name' => 'Owner Santai Kawan',
            'email' => 'owner@santaikawankopi.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        // Membuat akun Staf Barista
        User::create([
            'name' => 'Staf Barista',
            'email' => 'staf@santaikawankopi.com',
            'password' => Hash::make('password123'),
            'role' => 'staf',
        ]);
    }
}