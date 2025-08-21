<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Response;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pegawai::query();
        
        // Search functionality
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nip', 'like', "%$searchTerm%")
                  ->orWhere('nama', 'like', "%$searchTerm%")
                  ->orWhere('jabatan', 'like', "%$searchTerm%")
                  ->orWhere('unit_kerja', 'like', "%$searchTerm%");
            });
        }
        
        // Sorting functionality
        $sortField = $request->sort ?? 'nama';
        $sortDirection = $request->direction ?? 'asc';
        
        // Validate sort field to prevent SQL injection
        $validSortFields = ['nip', 'nama', 'jabatan', 'unit_kerja'];
        if (!in_array($sortField, $validSortFields)) {
            $sortField = 'nama';
        }
        
        $query->orderBy($sortField, $sortDirection);
        
        $pegawai = $query->paginate(10);
        
        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('pegawai.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:pegawai|max:18',
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:100',
            'unit_kerja' => 'required|max:56',
        ]);

        Pegawai::create($validated);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan');
    }

    public function show(Pegawai $pegawai)
    {
        return view('pegawai.show', compact('pegawai'));
    }

    public function edit(Pegawai $pegawai)
    {
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nip' => ['required', 'max:18', Rule::unique('pegawai')->ignore($pegawai->id)],
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:100',
            'unit_kerja' => 'required|max:56',
        ]);

        $pegawai->update($validated);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus');
    }

    public function export()
    {
        $data = Pegawai::all();
        
        $filename = "data_pegawai_".date('Ymd_His').".csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"'
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Header
            fputcsv($file, ['NIP', 'NAMA', 'JABATAN', 'UNIT_KERJA']);
            
            // Data
            foreach ($data as $item) {
                fputcsv($file, [
                    $item->nip,
                    $item->nama,
                    $item->jabatan,
                    $item->unit_kerja
                ]);
            }
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $fileContents = file($file->getPathname());
        $importedCount = 0;
        $skippedCount = 0;
        $errors = [];

        foreach ($fileContents as $key => $line) {
            // Skip empty lines
            if (trim($line) === '') {
                $skippedCount++;
                continue;
            }

            $data = str_getcsv($line, ',', '"', '\\');

            // Skip header if exists
            if ($key === 0 && strtoupper(trim($data[0])) === 'NIP') {
                continue;
            }

            // Validate data
            if (count($data) < 4 || empty($data[0])) {
                $errors[] = "Baris $key: Format tidak valid - " . implode(',', $data);
                $skippedCount++;
                continue;
            }

            try {
                Pegawai::updateOrCreate(
                    ['nip' => trim($data[0])],
                    [
                        'nama' => trim($data[1] ?? ''),
                        'jabatan' => trim($data[2] ?? ''),
                        'unit_kerja' => trim($data[3] ?? '')
                    ]
                );
                $importedCount++;
            } catch (\Exception $e) {
                $errors[] = "Baris $key: Gagal - " . $e->getMessage();
                $skippedCount++;
            }
        }

        $message = "Import selesai. $importedCount data berhasil diimpor";
        if ($skippedCount > 0) {
            $message .= ", $skippedCount data dilewati";
        }

        return back()
            ->with('import_result', $message)
            ->with('import_errors', $errors)
            ->with('imported_count', $importedCount)
            ->with('skipped_count', $skippedCount);
    }
}