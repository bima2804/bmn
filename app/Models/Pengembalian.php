<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalians';
    protected $fillable = [
        'peminjaman_id',
        'user_id',
        'tanggal',
        'kondisi',
        'status',
        'keterangan'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bmn()
    {
        return $this->hasOneThrough(
            Bmn::class,
            Peminjaman::class,
            'id',
            'id',
            'peminjaman_id',
            'bmn_id'
        );
    }
}