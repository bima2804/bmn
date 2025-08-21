<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use App\Models\Item;
use App\Models\Bmn;
use App\Models\Pegawai;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DistribusiController extends Controller
{
    public function index()
    {
        $distribusis = Distribusi::with(['item', 'lokasiTujuan'])
                        ->orderBy('tanggal_distribusi', 'desc')
                        ->paginate(10);

        return view('pages.distribusi.index', compact('distribusis'));
    }

    public function create()
    {
         $items = Bmn::all();
         $nama = Pegawai::all();
        return view('pages.distribusi.create', [
            'items' => $items,
            "nama" => $nama,
            'lokasis' => Lokasi::orderBy('nama_lokasi')->get(),
            'distribusi' => new Distribusi([
                'tanggal_distribusi' => Carbon::now(),
                'kondisi' => 'baik'
            ])
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal_distribusi' => 'required|date',
            'lokasi_tujuan_id' => 'required|exists:lokasis,id',
            'penerima' => 'required|string|max:100',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'dokumen_ba' => 'nullable|file|mimes:pdf|max:2048',
            'tanda_tangan' => 'nullable|string',
            'catatan' => 'nullable|string'
        ]);

        $data = $request->except(['dokumen_ba', 'tanda_tangan']);

        if ($request->hasFile('dokumen_ba')) {
            $data['dokumen_ba'] = $request->file('dokumen_ba')->store('dokumen_ba', 'public');
        }

        if ($request->filled('tanda_tangan')) {
            $data['tanda_tangan'] = $this->saveSignature($request->tanda_tangan);
        }

        Distribusi::create($data);

        return redirect()->route('distribusi.index')
                         ->with('success', 'Data distribusi berhasil ditambahkan');
    }

    public function show(Distribusi $distribusi)
    {
        return view('pages.distribusi.show', compact('distribusi'));
    }

    public function edit(Distribusi $distribusi)
    {
        return view('pages.distribusi.edit', [
            'distribusi' => $distribusi,
            'items' => Item::orderBy('nama_barang')->get(),
            'lokasis' => Lokasi::orderBy('nama_lokasi')->get()
        ]);
    }

    public function update(Request $request, Distribusi $distribusi)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal_distribusi' => 'required|date',
            'lokasi_tujuan_id' => 'required|exists:lokasis,id',
            'penerima' => 'required|string|max:100',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'dokumen_ba' => 'nullable|file|mimes:pdf|max:2048',
            'tanda_tangan' => 'nullable|string',
            'catatan' => 'nullable|string'
        ]);

        $data = $request->except(['dokumen_ba', 'tanda_tangan']);

        if ($request->hasFile('dokumen_ba')) {
            if ($distribusi->dokumen_ba) {
                Storage::disk('public')->delete($distribusi->dokumen_ba);
            }
            $data['dokumen_ba'] = $request->file('dokumen_ba')->store('dokumen_ba', 'public');
        }

        if ($request->filled('tanda_tangan')) {
            if ($distribusi->tanda_tangan) {
                Storage::disk('public')->delete($distribusi->tanda_tangan);
            }
            $data['tanda_tangan'] = $this->saveSignature($request->tanda_tangan);
        }

        $distribusi->update($data);

        return redirect()->route('distribusi.index')
                         ->with('success', 'Data distribusi berhasil diperbarui');
    }

    public function destroy(Distribusi $distribusi)
    {
        if ($distribusi->dokumen_ba) {
            Storage::disk('public')->delete($distribusi->dokumen_ba);
        }
        if ($distribusi->tanda_tangan) {
            Storage::disk('public')->delete($distribusi->tanda_tangan);
        }

        $distribusi->delete();

        return redirect()->route('distribusi.index')
                         ->with('success', 'Data distribusi berhasil dihapus');
    }

    protected function saveSignature($signature)
    {
        $image = str_replace('data:image/png;base64,', '', $signature);
        $image = str_replace(' ', '+', $image);
        $imageName = 'signatures/' . uniqid() . '.png';
        
        Storage::disk('public')->put($imageName, base64_decode($image));
        
        return $imageName;
    }
}