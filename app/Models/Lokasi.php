<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Item;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = ['nama_lokasi', 'penanggung_jawab'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function distribusis()
    {
        return $this->hasMany(Distribusi::class, 'lokasi_tujuan_id');
    }

}
