<?php

namespace App\Exports;

use App\Models\Bmn;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BmnExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $filter;

    public function __construct($filter = [])
    {
        $this->filter = $filter;
    }

    public function collection()
    {
        return Bmn::query()
            ->when($this->filter['jenis_bmn'] ?? null, function($query, $jenis) {
                return $query->where('jenis_bmn', $jenis);
            })
            ->when($this->filter['kondisi'] ?? null, function($query, $kondisi) {
                return $query->where('kondisi', $kondisi);
            })
            ->when($this->filter['status'] ?? null, function($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('kode_barang')
            ->get();
    }

    public function headings(): array
    {
        return [
            'KODE BARANG',
            'NAMA BARANG',
            'JENIS BMN',
            'MERK',
            'TIPE',
            'TAHUN PENGADAAN',
            'NILAI PEROLEHAN',
            'KONDISI',
            'STATUS',
            'LOKASI',
            'PENANGGUNG JAWAB',
            'NO. POLISI',
            'NO. RANGKA',
            'NO. MESIN'
        ];
    }

    public function map($bmn): array
    {
        return [
            $bmn->kode_barang,
            $bmn->nama_barang,
            $bmn->jenis_bmn,
            $bmn->merk,
            $bmn->tipe,
            $bmn->tahun_pengadaan,
            number_format($bmn->nilai_perolehan, 2),
            ucfirst(str_replace('_', ' ', $bmn->kondisi)),
            ucfirst(str_replace('_', ' ', $bmn->status)),
            $bmn->lokasi,
            $bmn->penanggung_jawab,
            $bmn->no_polisi,
            $bmn->no_rangka,
            $bmn->no_mesin
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => ['argb' => 'FFD9D9D9']
                ]
            ],
        ];
    }
}