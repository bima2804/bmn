<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bmn extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'jenis_bmn',
        'merk',
        'tipe',
        'tahun_perolehan',
        'nilai_perolehan',
        'kondisi',
        'status_penggunaan',
        'lokasi',
        'penanggung_jawab',
        'keterangan',
        'foto'
    ];

    protected $casts = [
        'tahun_perolehan' => 'integer',
        'nilai_perolehan' => 'decimal:2'
    ];

    
    public const JENIS = ['TANAH', 'ALAT', 'KENDARAAN', 'BANGUNAN', 'PERALATAN'];
    public const KONDISI = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
    public const STATUS = ['Digunakan', 'Tidak Digunakan', 'Dalam Perbaikan'];
    

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status_penggunaan', 'Digunakan');
    }

    // Relationships
    public function distribusi()
    {
        return $this->hasMany(Distribusi::class);
    }

    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class);
    }
}