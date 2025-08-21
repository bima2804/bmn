<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\Item;
use Illuminate\Http\Request;

class PengadaanController extends Controller
{
    public function index()
    {
        // ambil data pengadaan + relasi item, paginate
        $pengadaans = Pengadaan::with('item')
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view('pengadaan.index', compact('pengadaans'));
    }

    public function create()
    {
        // urut berdasarkan nama_barang, bukan kode
        $items = Item::orderBy('nama_barang')->get();
        return view('pengadaan.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_ba' => 'required|string|max:50|unique:pengadaans,nomor_ba',
            'tanggal'  => 'required|date',
            'item_id'  => 'required|exists:items,id',
            'qty'      => 'required|integer|min:1',
            'catatan'  => 'nullable|string',
        ]);

        Pengadaan::create($request->only([
            'nomor_ba','tanggal','item_id','qty','catatan'
        ]));

        return redirect()->route('pengadaan.index')
                         ->with('success','Pengadaan berhasil disimpan.');
    }

    public function edit(Pengadaan $pengadaan)
    {
        $items = Item::orderBy('nama_barang')->get();
        return view('pengadaan.edit', compact('pengadaan','items'));
    }

    public function update(Request $request, Pengadaan $pengadaan)
    {
        $request->validate([
            'nomor_ba' => 'required|string|max:50|unique:pengadaans,nomor_ba,'.$pengadaan->id,
            'tanggal'  => 'required|date',
            'item_id'  => 'required|exists:items,id',
            'qty'      => 'required|integer|min:1',
            'catatan'  => 'nullable|string',
        ]);

        $pengadaan->update($request->only([
            'nomor_ba','tanggal','item_id','qty','catatan'
        ]));

        return redirect()->route('pengadaan.index')
                         ->with('success','Pengadaan berhasil diupdate.');
    }

    public function destroy(Pengadaan $pengadaan)
    {
        $pengadaan->delete();
        return back()->with('success','Pengadaan berhasil dihapus.');
    }
}
