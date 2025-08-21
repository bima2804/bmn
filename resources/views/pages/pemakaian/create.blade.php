@extends('layouts.app')

@section('title', 'Tambah Pemakaian Baru')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Form Pemakaian BMN</h1>
                    <p class="mt-1 text-sm text-gray-500">Lengkapi formulir untuk mencatat pemakaian barang</p>
                </div>
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-blue-500">
                                <i class="fas fa-home"></i>
                                <span class="sr-only">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                        </li>
                        <li>
                            <a href="{{ route('pemakaian.index') }}" class="text-gray-400 hover:text-blue-500 text-sm">
                                Pemakaian
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                        </li>
                        <li class="text-sm font-medium text-blue-500">
                            Tambah Baru
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <form action="{{ route('pemakaian.store') }}" method="POST">
                @csrf
                
                <!-- Form Sections -->
                <div class="space-y-8 divide-y divide-gray-200 p-8">
                    <!-- Informasi Barang Section -->
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-box text-sm"></i>
                                </span>
                                Informasi Barang
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Detail barang yang akan digunakan</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Barang Selection -->
                            <div class="col-span-1">
                                <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Barang</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                    <select id="barang_id" name="barang_id" 
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5"
                                            required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}
                                                data-kode="{{ $barang->kode_barang }}"
                                                data-lokasi="{{ $barang->lokasi->nama_lokasi ?? '-' }}"
                                                data-kondisi="{{ $barang->kondisi }}"
                                                data-status="{{ $barang->status_penggunaan }}">
                                                {{ $barang->nama_barang }} ({{ $barang->kode_barang }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('barang_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                
                                <!-- Barang Details (auto-filled) -->
                                <div id="barang-details" class="mt-3 p-3 bg-gray-50 rounded-md hidden">
                                    <div class="grid grid-cols-2 gap-2 text-sm">
                                        <div class="text-gray-500">Kode:</div>
                                        <div id="detail-kode" class="font-medium"></div>
                                        
                                        <div class="text-gray-500">Lokasi Saat Ini:</div>
                                        <div id="detail-lokasi" class="font-medium"></div>
                                        
                                        <div class="text-gray-500">Kondisi:</div>
                                        <div id="detail-kondisi" class="font-medium"></div>
                                        
                                        <div class="text-gray-500">Status:</div>
                                        <div id="detail-status" class="font-medium"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tanggal Pemakaian -->
                            <div class="col-span-1">
                                <label for="tanggal_pemakaian" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pemakaian</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="far fa-calendar-alt text-gray-400"></i>
                                    </div>
                                    <input type="date" id="tanggal_pemakaian" name="tanggal_pemakaian" 
                                           value="{{ old('tanggal_pemakaian', date('Y-m-d')) }}"
                                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5"
                                           required>
                                </div>
                                @error('tanggal_pemakaian')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pengguna Section -->
                    <div class="pt-8 space-y-6">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-user text-sm"></i>
                                </span>
                                Informasi Pengguna
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Detail pihak yang menggunakan barang</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Pengguna Selection -->
                            <div class="col-span-1">
                                <label for="pengguna_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Pengguna</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-users text-gray-400"></i>
                                    </div>
                                    <select id="pengguna_id" name="pengguna_id" 
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5"
                                            required>
                                        <option value="">-- Pilih Pengguna --</option>
                                        @foreach($penggunas as $pengguna)
                                            <option value="{{ $pengguna->id }}" {{ old('pengguna_id') == $pengguna->id ? 'selected' : '' }}>
                                                {{ $pengguna->name }} ({{ $pengguna->jabatan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('pengguna_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Lokasi Pemakaian -->
                            <div class="col-span-1">
                                <label for="lokasi_id" class="block text-sm font-medium text-gray-700 mb-1">Lokasi Pemakaian</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    </div>
                                    <select id="lokasi_id" name="lokasi_id" 
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5"
                                            required>
                                        <option value="">-- Pilih Lokasi --</option>
                                        @foreach($lokasis as $lokasi)
                                            <option value="{{ $lokasi->id }}" {{ old('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                                                {{ $lokasi->nama_lokasi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('lokasi_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan Section -->
                    <div class="pt-8 space-y-6">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-info-circle text-sm"></i>
                                </span>
                                Keterangan Tambahan
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Catatan penting terkait pemakaian</p>
                        </div>

                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Catatan Pemakaian</label>
                            <textarea id="keterangan" name="keterangan" rows="4"
                                      class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md p-3"
                                      placeholder="Deskripsi penggunaan barang, tujuan, atau informasi lainnya">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Footer -->
                <div class="px-8 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('pemakaian.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-times mr-2"></i> Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan Pemakaian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Show barang details when selected
    document.getElementById('barang_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const detailsContainer = document.getElementById('barang-details');
        
        if (selectedOption.value) {
            // Fill details
            document.getElementById('detail-kode').textContent = selectedOption.dataset.kode;
            document.getElementById('detail-lokasi').textContent = selectedOption.dataset.lokasi;
            document.getElementById('detail-kondisi').textContent = selectedOption.dataset.kondisi;
            document.getElementById('detail-status').textContent = selectedOption.dataset.status;
            
            // Show details container
            detailsContainer.classList.remove('hidden');
        } else {
            detailsContainer.classList.add('hidden');
        }
    });

    // Initialize with selected value if exists
    document.addEventListener('DOMContentLoaded', function() {
        const barangSelect = document.getElementById('barang_id');
        if (barangSelect.value) {
            barangSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush