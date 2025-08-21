<?php

namespace Database\Seeders;

use App\Models\Bmn;
use Illuminate\Database\Seeder;

class BmnSeeder extends Seeder
{
    public function run()
    {
        $bmns = [
            [
                'kode_barang' => 'BMN-001',
                'nama_barang' => 'Komputer Desktop',
                'jenis_bmn' => 'TIK',
                'tahun_pengadaan' => 2023,
                'nilai_perolehan' => 10000000,
                'kondisi' => 'baik',
                'status' => 'tersedia',
                'lokasi' => 'Ruang Server', // Tambahkan ini
                'penanggung_jawab' => 'Admin IT' // Tambahkan jika kolom ini juga required
            ],
            [
                'kode_barang' => 'BMN-002', 
                'nama_barang' => 'Printer Laser',
                'jenis_bmn' => 'TIK',
                'tahun_pengadaan' => 2022,
                'nilai_perolehan' => 5000000,
                'kondisi' => 'baik',
                'status' => 'tersedia',
                'lokasi' => 'Ruang Administrasi',
                'penanggung_jawab' => 'Staff TU'
            ]
        ];

        foreach ($bmns as $bmn) {
            Bmn::create($bmn);
        }
    }
}