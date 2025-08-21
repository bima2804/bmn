<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghapusan extends Model
{
    // Jika tabelmu bernama lain, atur di sini:
    // protected $table = 'nama_tabel_penghapusan';

    protected $fillable = [
        'item_id',
        'tanggal_penghapusan',
        'alasan',
        'sk_penghapusan',
        // … kolom lain sesuai migrasi
    ];

    /**
     * Relasi ke Item
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
