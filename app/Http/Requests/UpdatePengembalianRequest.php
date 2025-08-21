<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePengembalianRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tanggal' => 'required|date',
            'bmn_id' => 'required|exists:bmn,id',
            'peminjam_id' => 'required|exists:peminjam,id',
            'status' => 'required|in:diajukan,disetujui,ditolak',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan' => 'nullable|string',
        ];
    }
}