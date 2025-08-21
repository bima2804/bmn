<?php

namespace Database\Factories;

use App\Models\Bmn;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeminjamanFactory extends Factory
{
    public function definition()
    {
        return [
            'bmn_id' => Bmn::factory(),
            'user_id' => User::factory(),
            'tanggal_pinjam' => $this->faker->date(),
            'tanggal_kembali' => $this->faker->date(),
            'keperluan' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['diajukan', 'dipinjam', 'dikembalikan', 'ditolak']),
        ];
    }
}