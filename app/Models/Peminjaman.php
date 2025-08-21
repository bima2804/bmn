<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'bmn_id',
        'user_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'keperluan',
        'status'
    ];

    public function bmn()
    {
        return $this->belongsTo(Bmn::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}