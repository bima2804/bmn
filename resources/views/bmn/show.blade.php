<!-- resources/views/bmn/show.blade.php -->
@extends('layouts.app')

@section('title', 'Detail Data BMN')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Detail Data BMN</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Column 1 -->
            <div>
                <div class="mb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Informasi Utama</h3>
                    <dl class="divide-y divide-gray-200">
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Kode Barang</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->kode_barang }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nama Barang</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->nama_barang }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Jenis BMN</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $bmn->jenis_bmn == 'TIK' ? 'bg-blue-100 text-blue-800' : 
                                       ($bmn->jenis_bmn == 'Kendaraan' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ $bmn->jenis_bmn }}
                                </span>
                            </dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Merk</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->merk ?? '-' }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Tipe</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->tipe ?? '-' }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Serial Number</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->serial_number ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Column 2 -->
            <div>
                <div class="mb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Status & Kondisi</h3>
                    <dl class="divide-y divide-gray-200">
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Tahun Pengadaan</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->tahun_pengadaan }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nilai Perolehan</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">Rp {{ number_format($bmn->nilai_perolehan, 2) }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Kondisi</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $bmn->kondisi == 'baik' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($bmn->kondisi) }}
                                </span>
                            </dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $bmn->status == 'tersedia' ? 'bg-green-100 text-green-800' : 
                                       ($bmn->status == 'dihapuskan' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($bmn->status) }}
                                </span>
                            </dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Lokasi</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->lokasi }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Penanggung Jawab</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->penanggung_jawab }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nomor Register</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->nomor_register ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Vehicle Specific Information -->
        @if($bmn->jenis_bmn == 'Kendaraan')
        <div class="mt-6 border-t pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Kendaraan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dl class="divide-y divide-gray-200">
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nomor Polisi</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->no_polisi ?? '-' }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nomor Rangka</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->no_rangka ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <dl class="divide-y divide-gray-200">
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nomor Mesin</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->no_mesin ?? '-' }}</dd>
                        </div>
                        <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nomor BPKB</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ $bmn->no_bpkb ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
        @endif

        <!-- Foto Barang -->
        @if($bmn->foto_barang)
        <div class="mt-6 border-t pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Foto Barang</h3>
            <div class="w-full md:w-1/2">
                <img src="{{ asset('storage/' . $bmn->foto_barang) }}" alt="Foto BMN" class="rounded-lg shadow">
            </div>
        </div>
        @endif

        <div class="mt-8 flex justify-end">
            <a href="{{ route('bmn.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded mr-2 hover:bg-gray-400">
                Kembali
            </a>
            <a href="{{ route('bmn.edit', $bmn->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded mr-2 hover:bg-yellow-600">
                Edit
            </a>
            <form action="{{ route('bmn.destroy', $bmn->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection