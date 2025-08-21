<?php

namespace App\Http\Controllers;

use App\Models\Pemakaian;
use App\Models\Item;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Http\Request;

class PemakaianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pemakaians = Pemakaian::with(['item', 'pengguna', 'lokasi'])
                        ->orderBy('tanggal_pemakaian', 'desc')
                        ->paginate(10);

        return view('pages.pemakaian.index', compact('pemakaians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::where('status', 'tersedia') // Only available items
                   ->orderBy('nama_barang')
                   ->get();
                   
        $penggunas = User::orderBy('name')->get();
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('pages.pemakaian.create', [
            'barangs' => $items,  // This fixes the undefined variable error
            'penggunas' => $penggunas,
            'lokasis' => $lokasis,
            'items' => $items     // Keeping original variable for consistency
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal_pemakaian' => 'required|date',
            'pengguna_id' => 'required|exists:users,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Update item status to 'dipakai'
        Item::where('id', $validated['item_id'])->update(['status' => 'dipakai']);

        Pemakaian::create($validated);

        return redirect()->route('pemakaian.index')
                         ->with('success', 'Data pemakaian berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemakaian $pemakaian)
    {
        return view('pages.pemakaian.show', compact('pemakaian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemakaian $pemakaian)
    {
        $items = Item::orderBy('nama_barang')->get();
        $penggunas = User::orderBy('name')->get();
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('pages.pemakaian.edit', compact('pemakaian', 'items', 'penggunas', 'lokasis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemakaian $pemakaian)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal_pemakaian' => 'required|date',
            'pengguna_id' => 'required|exists:users,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Update item status if changed
        if ($pemakaian->item_id != $validated['item_id']) {
            Item::where('id', $pemakaian->item_id)->update(['status' => 'tersedia']);
            Item::where('id', $validated['item_id'])->update(['status' => 'dipakai']);
        }

        $pemakaian->update($validated);

        return redirect()->route('pemakaian.index')
                         ->with('success', 'Data pemakaian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemakaian $pemakaian)
    {
        // Set item status back to 'tersedia'
        Item::where('id', $pemakaian->item_id)->update(['status' => 'tersedia']);
        
        $pemakaian->delete();

        return redirect()->route('pemakaian.index')
                         ->with('success', 'Data pemakaian berhasil dihapus.');
    }

    /**
     * Additional method for item availability check
     */
    public function checkAvailability($itemId)
    {
        $item = Item::findOrFail($itemId);
        return response()->json(['available' => $item->status === 'tersedia']);
    }
}