<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Bmn;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with(['peminjaman.bmn', 'user'])
            ->when(request('tanggal'), function($query) {
                $query->whereDate('tanggal', request('tanggal'));
            })
            ->when(request('kode_bmn'), function($query) {
                $query->whereHas('peminjaman.bmn', function($q) {
                    $q->where('kode', 'like', '%'.request('kode_bmn').'%');
                });
            })
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->latest()
            ->paginate(10);

        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create()
{
    $bmns = Bmn::all();
    $peminjamans = Peminjaman::with('bmn')->where('status', 'dipinjam')->get();
    
    return view('pengembalian.create', [
        'bmns' => $bmns,
        'peminjamans' => $peminjamans
    ]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'tanggal' => 'required|date',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan' => 'nullable|string',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        $validated['user_id'] = auth()->id();

        Pengembalian::create($validated);

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil ditambahkan');
    }

    public function show(Pengembalian $pengembalian)
    {
        return view('pengembalian.show', compact('pengembalian'));
    }

    public function edit(Pengembalian $pengembalian)
    {
        $bmns = Bmn::all();
        $peminjamans = Peminjaman::with('bmn')->get();
        
        return view('pengembalian.edit', compact('pengembalian', 'bmns', 'peminjamans'));
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'tanggal' => 'required|date',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan' => 'nullable|string',
        ]);

        $pengembalian->update($validated);

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diperbarui');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        $pengembalian->delete();

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil dihapus');
    }

    public function approve(Pengembalian $pengembalian)
    {
        $pengembalian->update(['status' => 'disetujui']);
        $pengembalian->peminjaman->bmn->update(['status' => 'tersedia']);
        $pengembalian->peminjaman->update(['status' => 'dikembalikan']);

        return back()->with('success', 'Pengembalian telah disetujui');
    }

    public function reject(Pengembalian $pengembalian)
    {
        $pengembalian->update(['status' => 'ditolak']);

        return back()->with('success', 'Pengembalian telah ditolak');
    }
}