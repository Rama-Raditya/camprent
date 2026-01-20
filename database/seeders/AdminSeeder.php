<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!User::where('email', 'admin@camprent.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@camprent.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        }
    }
}