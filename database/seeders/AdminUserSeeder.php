<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ruangseduh.test'],
            [
                'name' => 'Admin Ruang Seduh',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
