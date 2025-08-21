<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Distribusi extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'lokasi_tujuan_id',
        'tanggal_distribusi',
        'penerima',
        'kondisi',
        'catatan',
        'dokumen_ba',
        'tanda_tangan'
    ];

    protected $casts = [
        'tanggal_distribusi' => 'datetime'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function lokasiTujuan()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_tujuan_id');
    }
}