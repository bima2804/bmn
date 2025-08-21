<?php

namespace App\Http\Controllers;

use App\Models\Penghapusan;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenghapusanController extends Controller
{
    public function index()
    {
        $penghapusans = Penghapusan::with('item')
            ->latest()
            ->paginate(10); // Pagination with 10 items per page
        
        return view('penghapusan.index', compact('penghapusans'));
    }

    public function create()
    {
        $items = Item::all();
        return view('penghapusan.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal_penghapusan' => 'required|date',
            'alasan' => 'required|string',
            'sk_penghapusan' => 'nullable|file|mimes:pdf,doc,docx'
        ]);

        $path = null;
        if ($request->hasFile('sk_penghapusan')) {
            $path = $request->file('sk_penghapusan')->store('sk_penghapusan', 'public');
        }

        Penghapusan::create([
            'item_id' => $request->item_id,
            'tanggal_penghapusan' => $request->tanggal_penghapusan,
            'alasan' => $request->alasan,
            'sk_penghapusan' => $path
        ]);

        return redirect()->route('penghapusan.index')
            ->with('success', 'Data penghapusan berhasil ditambahkan.');
    }
}