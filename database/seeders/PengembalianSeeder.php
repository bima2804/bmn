<?php

namespace Database\Seeders;

use App\Models\Pengembalian;
use Illuminate\Database\Seeder;

class PengembalianSeeder extends Seeder
{
    public function run()
    {
        // Pastikan hanya membuat pengembalian untuk peminjaman yang belum dikembalikan
        $peminjamans = \App\Models\Peminjaman::where('status', 'dipinjam')->get();
        
        foreach ($peminjamans as $peminjaman) {
            Pengembalian::factory()->create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $peminjaman->user_id,
            ]);
            
            // Update status peminjaman
            $peminjaman->update(['status' => 'dikembalikan']);
        }
    }
}