<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'unit_kerja' => 'Administrator',
            'nip' => '12345678',
            'jabatan' => 'Administrator',
            'no_hp' => '08123456789'
        ]);
    }
}