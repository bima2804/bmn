<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // kalau email ini sudah ada, dia akan update; kalau belum, dia akan create
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Test User',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
