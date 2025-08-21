<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // database/seeders/DatabaseSeeder.php
public function run()
{
    \App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@bmn.go.id',
        'password' => bcrypt('password123'),
        'unit_kerja' => 'Administrator'
    ]);
}
}
