<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Item;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id', 'jenis_dokumen', 'tahun', 'file_path', 'uploaded_by'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
