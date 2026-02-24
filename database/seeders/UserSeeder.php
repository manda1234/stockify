<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@stockify.local',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        User::create([
            'name' => 'Manajer Gudang',
            'email' => 'manajer@stockify.local',
            'password' => Hash::make('password'),
            'role' => 'Manajer Gudang',
        ]);

        User::create([
            'name' => 'Staff Gudang',
            'email' => 'staff@stockify.local',
            'password' => Hash::make('password'),
            'role' => 'Staff Gudang',
        ]);
    }
}