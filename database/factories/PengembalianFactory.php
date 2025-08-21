<?php

namespace Database\Factories;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PengembalianFactory extends Factory
{
    public function definition()
    {
        return [
            'peminjaman_id' => Peminjaman::factory(),
            'user_id' => User::factory(),
            'tanggal' => $this->faker->date(),
            'kondisi' => $this->faker->randomElement(['baik', 'rusak_ringan', 'rusak_berat']),
            'status' => 'diajukan',
            'keterangan' => $this->faker->sentence(),
        ];
    }
}