<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gudang.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Manajer
        User::create([
            'name' => 'Manajer User',
            'email' => 'manajer@gudang.com',
            'password' => Hash::make('password123'),
            'role' => 'manajer',
        ]);

        // Staf Gudang
        User::create([
            'name' => 'Staf Gudang User',
            'email' => 'staf@gudang.com',
            'password' => Hash::make('password123'),
            'role' => 'staf_gudang',
        ]);
    }
}