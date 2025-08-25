<?php

namespace App\Http\Controllers;

use App\Models\Bmn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BmnController extends Controller
{
    public function index(Request $request)
    {
        // Calculate statistics
        $stats = [
            'total' => Bmn::count(),
            'baik' => Bmn::where('kondisi', 'Baik')->count(),
            'digunakan' => Bmn::where('status_penggunaan', 'Digunakan')->count(),
            'nilai_total' => Bmn::sum('nilai_perolehan')
        ];

        $bmns = Bmn::query()
            ->when($request->jenis_bmn, fn($q) => $q->where('jenis_bmn', $request->jenis_bmn))
            ->when($request->kondisi, fn($q) => $q->where('kondisi', $request->kondisi))
            ->when($request->search, fn($q) => $q->where('nama_barang', 'like', '%'.$request->search.'%'))
            ->orderBy('kode_barang')
            ->paginate(10);

        return view('bmn.index', [
            'bmns' => $bmns,
            'stats' => $stats
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:5120'
        ]);

        $file = $request->file('file');
        $csvData = file_get_contents($file->getRealPath());
        
        // Konversi encoding ke UTF-8 jika perlu
        if (!mb_check_encoding($csvData, 'UTF-8')) {
            $csvData = mb_convert_encoding($csvData, 'UTF-8', 'auto');
        }

        // Normalize line endings
        $csvData = str_replace("\r\n", "\n", $csvData);
        $csvData = str_replace("\r", "\n", $csvData);

        $rows = array_map('str_getcsv', explode("\n", $csvData));
        $header = array_shift($rows);

        // Normalize header names
        $header = array_map(function($item) {
            $item = trim($item);
            $item = strtolower($item);
            $item = str_replace([' ', '-', '.', '"', "'"], '_', $item);
            $item = preg_replace('/[^a-z0-9_]/', '', $item);
            return $item;
        }, $header);

        $importedCount = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            // Skip empty rows
            if (empty($row) || (count($row) === 1 && empty($row[0]))) continue;
            
            // Skip if row doesn't match header count
            if (count($row) != count($header)) {
                $errors[] = "Baris " . ($index + 2) . ": Jumlah kolom tidak sesuai (ditemukan " . count($row) . ", diharapkan " . count($header) . ")";
                continue;
            }

            $rowData = array_combine($header, $row);
            
            try {
                // Log raw data for debugging
                Log::debug('Processing row:', $rowData);

                // Parse tanggal perolehan
                $tahunPerolehan = $this->parseTahunPerolehan(
                    $this->getValue($rowData, ['tanggal_perolehan', 'tgl_perolehan', 'tahun_perolehan', 'tahun', 'year', 'acquisition_date'])
                );

                $data = [
                    'kode_barang' => $this->getValue($rowData, ['kode_barang', 'kode', 'kodebarang', 'nomor_barang', 'no_barang', 'nup']),
                    'nama_barang' => $this->getValue($rowData, ['nama_barang', 'nama', 'namabarang', 'nama_aset', 'barang']),
                    'jenis_bmn' => $this->simplifyJenisBmn($this->getValue($rowData, ['jenis_bmn', 'jenis', 'kategori', 'type_bmn'])),
                    'merk' => $this->getValue($rowData, ['merk', 'brand', 'merek', 'manufacturer']),
                    'tipe' => $this->getValue($rowData, ['tipe', 'type', 'model', 'varian']),
                    'tahun_perolehan' => $tahunPerolehan,
                    'nilai_perolehan' => $this->parseNilai($this->getValue($rowData, ['nilai_perolehan', 'nilai', 'harga', 'value', 'harga_perolehan', 'amount'], 0)),
                    'kondisi' => $this->simplifyKondisi($this->getValue($rowData, ['kondisi', 'condition', 'keadaan', 'status_kondisi'], 'Baik')),
                    'status_penggunaan' => $this->simplifyStatus($this->getValue($rowData, ['status_penggunaan', 'status', 'penggunaan', 'usage_status'])),
                    'lokasi' => $this->getValue($rowData, ['lokasi', 'location', 'tempat', 'place'], 'Belum ditentukan'),
                    'penanggung_jawab' => $this->getValue($rowData, ['penanggung_jawab', 'penanggungjawab', 'pj', 'pic', 'responsible_person'], 'Belum ditentukan'),
                    'keterangan' => $this->getValue($rowData, ['keterangan', 'catatan', 'note', 'deskripsi', 'description'], '')
                ];

                // Validasi data
                $validator = Validator::make($data, [
                    'kode_barang' => 'required|max:20',
                    'nama_barang' => 'required|max:100',
                    'jenis_bmn' => 'required|in:TANAH,ALAT,KENDARAAN,BANGUNAN,PERALATAN',
                    'tahun_perolehan' => 'required|integer|min:1000|max:'.(date('Y')+1),
                    'nilai_perolehan' => 'required|numeric|min:0',
                    'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
                    'status_penggunaan' => 'required|in:Digunakan,Tidak Digunakan,Dalam Perbaikan',
                    'lokasi' => 'required|max:100',
                ]);

                if ($validator->fails()) {
                    $errors[] = "Baris " . ($index + 2) . ": " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Cek duplikasi kode_barang
                if (Bmn::where('kode_barang', $data['kode_barang'])->exists()) {
                    $errors[] = "Baris " . ($index + 2) . ": Kode barang '{$data['kode_barang']}' sudah ada";
                    continue;
                }

                Bmn::create($data);
                $importedCount++;

            } catch (\Exception $e) {
                $errors[] = "Baris " . ($index + 2) . ": " . $e->getMessage();
                Log::error('Import error on row ' . ($index + 2) . ': ' . $e->getMessage());
            }
        }

        $message = "Berhasil mengimport $importedCount data BMN";
        if (!empty($errors)) {
            $message .= ". Terdapat " . count($errors) . " error: " . implode('; ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= " dan " . (count($errors) - 5) . " error lainnya";
            }
            session()->flash('import_errors', array_slice($errors, 0, 10));
        }

        return redirect()->route('bmn.index')
            ->with('import_result', $message);
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_import_bmn.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            // Header dengan format yang diharapkan
            fputcsv($file, [
                'No',
                'Kode Barang',
                'Nama Barang',
                'Merk',
                'NUP',
                'Kondisi',
                'Tanggal Perolehan',
                'Nilai Perolehan'
            ]);

            // Contoh data 1
            fputcsv($file, [
                '1',
                'BMN-001',
                'Laptop',
                'Dell',
                '123456',
                'Baik',
                '2022-01-15',
                '15000000'
            ]);

            // Contoh data 2
            fputcsv($file, [
                '2',
                'BMN-002',
                'Kendaraan Dinas',
                'Toyota',
                '789012',
                'Baik',
                '2020-05-20',
                '250000000'
            ]);

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

        /**
         * Tampilkan form tambah BMN.
         */
    public function create()
    {

        return view('bmn.create', [
    'jenisList' => Bmn::JENIS,
    'kondisiList' => Bmn::KONDISI,
    'statusList' => Bmn::STATUS,
        ]);
    }

        /**
         * Simpan data BMN baru.
         */
        public function store(Request $request)
        {
            $validated = $request->validate([
                'kode_barang' => 'required|max:20|unique:bmns,kode_barang',
                'nama_barang' => 'required|max:100',
                'jenis_bmn' => 'required|in:TANAH,ALAT,KENDARAAN,BANGUNAN,PERALATAN',
                'merk' => 'nullable|max:50',
                'tipe' => 'nullable|max:50',
                'tahun_perolehan' => 'required|integer|min:1000|max:'.(date('Y')+1),
                'nilai_perolehan' => 'required|numeric|min:0',
                'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
                'status_penggunaan' => 'required|in:Digunakan,Tidak Digunakan,Dalam Perbaikan',
                'lokasi' => 'required|max:100',
                'penanggung_jawab' => 'nullable|max:100',
                'keterangan' => 'nullable|max:255',
            ]);

            Bmn::create($validated);

            return redirect()->route('bmn.index')->with('success', 'Data BMN berhasil ditambahkan.');
        }
    // Helper methods
    private function getValue($rowData, $keys, $default = null)
    {
        foreach ($keys as $key) {
            if (isset($rowData[$key]) && $rowData[$key] !== '') {
                return trim($rowData[$key]);
            }
        }
        return $default;
    }

    private function parseNilai($value, $default = 0)
    {
        if (empty($value)) return $default;
        
        // Remove currency symbols and thousands separators
        $value = str_replace(['Rp', '.', ',', ' '], '', $value);
        
        // Convert to float
        return (float) $value;
    }

    private function parseTahunPerolehan($dateString)
    {
        if (empty($dateString)) return date('Y');
        
        try {
            // Coba parse sebagai format tanggal (YYYY-MM-DD)
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
                return Carbon::createFromFormat('Y-m-d', $dateString)->year;
            }
            
            // Coba parse sebagai format tahun saja
            if (preg_match('/^\d{4}$/', $dateString)) {
                $year = (int)$dateString;
                if ($year >= 1000 && $year <= (date('Y') + 1)) {
                    return $year;
                }
            }
            
            // Coba parse format lain
            $date = Carbon::parse($dateString);
            return $date->year;
        } catch (\Exception $e) {
            Log::warning("Gagal parse tanggal perolehan: $dateString, menggunakan tahun sekarang");
            return date('Y');
        }
    }

    private function simplifyJenisBmn($jenis)
    {
        if (empty($jenis)) return 'PERALATAN';
        
        $jenis = strtoupper(trim($jenis));
        if (str_contains($jenis, 'TANAH')) return 'TANAH';
        if (str_contains($jenis, 'ALAT') || str_contains($jenis, 'MESIN')) return 'ALAT';
        if (str_contains($jenis, 'KENDARAAN')) return 'KENDARAAN';
        if (str_contains($jenis, 'BANGUNAN')) return 'BANGUNAN';
        return 'PERALATAN';
    }

    private function simplifyKondisi($kondisi)
    {
        if (empty($kondisi)) return 'Baik';
        
        $kondisi = ucwords(strtolower(trim($kondisi)));
        if (str_contains($kondisi, 'Baik')) return 'Baik';
        if (str_contains($kondisi, 'Ringan')) return 'Rusak Ringan';
        if (str_contains($kondisi, 'Berat')) return 'Rusak Berat';
        return 'Baik';
    }

    private function simplifyStatus($status)
    {
        if (empty($status)) return 'Digunakan';
        
        $status = ucwords(strtolower(trim($status)));
        if (str_contains($status, 'Digunakan')) return 'Digunakan';
        if (str_contains($status, 'Perbaikan')) return 'Dalam Perbaikan';
        return 'Tidak Digunakan';
    }
}