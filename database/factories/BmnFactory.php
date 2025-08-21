<?php

namespace Database\Factories;

use App\Models\Bmn;
use Illuminate\Database\Eloquent\Factories\Factory;

class BmnFactory extends Factory
{
    protected $model = Bmn::class;

    public function definition()
    {
        return [
            'kode_barang' => 'BMN-'.$this->faker->unique()->numberBetween(1000, 9999),
            'nama_barang' => $this->faker->word,
            'jenis_bmn' => $this->faker->randomElement(['TIK', 'Non-TIK', 'Kendaraan']),
            'tahun_pengadaan' => $this->faker->year,
            'nilai_perolehan' => $this->faker->numberBetween(1000000, 10000000),
            'kondisi' => $this->faker->randomElement(['baik', 'rusak_ringan', 'rusak_berat']),
            'status' => 'tersedia',
            'lokasi' => $this->faker->word,
            'penanggung_jawab' => $this->faker->name
            // Tambahkan field lainnya sesuai kebutuhan
        ];
    }
}