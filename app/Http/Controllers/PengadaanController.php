<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\Item;
use App\Models\Bmn;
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
        $items = Item::all(); 
         $barang = Bmn::all();
        return view('pengadaan.create', [
            'items' => $items,
            'barang' => $barang
        
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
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
    $validatedData = $request->validate([
        'nomor_ba'        => 'required|string|max:255',
        'tanggal'         => 'required|date',
        
        'items'           => 'required|array|min:1', // Pastikan minimal ada 1 barang
        'items.*.item_id' => 'required|exists:items,id', // Validasi setiap item_id di dalam array
        'items.*.qty'     => 'required|integer|min:1',   // Validasi setiap qty di dalam array
        
        // Tambahkan validasi lain jika perlu
        'items.*.merk'    => 'nullable|string',
        'items.*.kondisi' => 'required|string',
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
