<?php

namespace App\Http\Controllers;

use App\Models\Bmn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OperatorBmnController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:operator');
    }

    public function index()
    {
        $bmns = Bmn::where('created_by', auth()->id())
                 ->orderBy('created_at', 'desc')
                 ->paginate(10);

        return view('operator.bmn.index', compact('bmns'));
    }

    public function create()
    {
        $jenisBmn = [
            'TIK' => 'TIK (Teknologi Informasi dan Komunikasi)',
            'Non-TIK' => 'Non-TIK (Peralatan Non Elektronik)',
            'Kendaraan' => 'Kendaraan'
        ];

        return view('operator.bmn.create', compact('jenisBmn'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:bmns|max:20',
            'nama_barang' => 'required|max:100',
            'jenis_bmn' => 'required|in:TIK,Non-TIK,Kendaraan',
            'merk' => 'nullable|max:50',
            'tahun_pengadaan' => 'required|integer|min:1000|max:'.(date('Y')+1),
            'lokasi' => 'required|max:100',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto_barang')) {
            $validated['foto_barang'] = $request->file('foto_barang')->store('bmn', 'public');
        }

        $validated['status'] = 'pending';
        $validated['created_by'] = auth()->id();
        $validated['penanggung_jawab'] = auth()->user()->name;

        Bmn::create($validated);

        return redirect()->route('operator.dashboard')
               ->with('success', 'Pengajuan BMN berhasil dikirim! Menunggu persetujuan admin.');
    }

    public function edit(Bmn $bmn)
    {
        $this->authorize('update', $bmn);

        $jenisBmn = [
            'TIK' => 'TIK (Teknologi Informasi dan Komunikasi)',
            'Non-TIK' => 'Non-TIK (Peralatan Non Elektronik)',
            'Kendaraan' => 'Kendaraan'
        ];

        return view('operator.bmn.edit', compact('bmn', 'jenisBmn'));
    }

    public function update(Request $request, Bmn $bmn)
    {
        $this->authorize('update', $bmn);

        $validated = $request->validate([
            'nama_barang' => 'required|max:100',
            'jenis_bmn' => 'required|in:TIK,Non-TIK,Kendaraan',
            'merk' => 'nullable|max:50',
            'tahun_pengadaan' => 'required|integer|min:1000|max:'.(date('Y')+1),
            'lokasi' => 'required|max:100',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto_barang')) {
            if ($bmn->foto_barang) {
                Storage::disk('public')->delete($bmn->foto_barang);
            }
            $validated['foto_barang'] = $request->file('foto_barang')->store('bmn', 'public');
        }

        $bmn->update($validated);

        return redirect()->route('operator.bmn.index')
               ->with('success', 'Data BMN berhasil diperbarui!');
    }

    public function show(Bmn $bmn)
    {
        $this->authorize('view', $bmn);
        return view('operator.bmn.show', compact('bmn'));
    }
}