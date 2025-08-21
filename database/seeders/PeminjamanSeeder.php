<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run()
    {
        // Buat 10 data peminjaman
        Peminjaman::factory()->count(10)->create();
    }
}