<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OperatorUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Operator BMN',
            'email' => 'operator@bmn.id',
            'password' => Hash::make('password123'),
            'role' => 'operator'
        ]);

        User::create([
            'name' => 'Admin BMN',
            'email' => 'admin@bmn.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
    }
}