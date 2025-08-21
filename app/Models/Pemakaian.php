<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemakaian extends Model
{
    protected $fillable = [
        'user_id',
        'bmn_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status', // pastikan ini ada
        'keterangan'
    ];
    
    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function bmn()
    {
        return $this->belongsTo(Bmn::class);
    }
}