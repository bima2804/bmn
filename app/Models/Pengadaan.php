<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    protected $table = 'pengadaans';

    protected $fillable = [
        'item_id',
        'tanggal',
        'nomor_ba',
        'qty',
        'catatan',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
