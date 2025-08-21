<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Document;
use App\Models\Lokasi;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang', 'nama_barang', 'tipe', 'imei', 'sn',
        'tahun_perolehan', 'harga_per_unit', 'jumlah', 'satuan',
        'kondisi', 'lokasi_id', 'sumber_dana'
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function distribusis()
    {
        return $this->hasMany(Distribusi::class);
    }

    public function pengembalians()
    {
    return $this->hasMany(Pengembalian::class);
    }


}
