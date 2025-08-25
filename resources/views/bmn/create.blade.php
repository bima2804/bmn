<!-- resources/views/bmn/create.blade.php -->
@extends('layouts.app')

@section('title', 'Tambah Data BMN')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Tambah Data BMN</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('bmn.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Column 1 -->
                <div>
                    <!-- Kode Barang -->
                    <div class="mb-4">
                        <label for="kode_barang" class="block text-sm font-medium text-gray-700 mb-1">Kode Barang *</label>
                        <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('kode_barang')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Barang -->
                    <div class="mb-4">
                        <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-1">Nama Barang *</label>
                        <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('nama_barang')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis BMN -->
                    <div class="mb-4">
                        <label for="jenis_bmn" class="block text-sm font-medium text-gray-700 mb-1">Jenis BMN *</label>
                        <select id="jenis_bmn" name="jenis_bmn"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Pilih Jenis BMN</option>
                            @foreach($jenisList as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_bmn') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        @error('jenis_bmn')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Merk -->
                    <div class="mb-4">
                        <label for="merk" class="block text-sm font-medium text-gray-700 mb-1">Merk</label>
                        <input type="text" id="merk" name="merk" value="{{ old('merk') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('merk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tipe -->
                    <div class="mb-4">
                        <label for="tipe" class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                        <input type="text" id="tipe" name="tipe" value="{{ old('tipe') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('tipe')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Column 2 -->
                <div>
                    <!-- Serial Number -->
                    <div class="mb-4">
                        <label for="serial_number" class="block text-sm font-medium text-gray-700 mb-1">Serial Number</label>
                        <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('serial_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Pengadaan -->
                    <div class="mb-4">
                        <label for="tahun_pengadaan" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pengadaan *</label>
                        <input type="number" id="tahun_pengadaan" name="tahun_pengadaan" value="{{ old('tahun_pengadaan') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            min="2000" max="{{ date('Y') + 1 }}" required>
                        @error('tahun_pengadaan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nilai Perolehan -->
                    <div class="mb-4">
                        <label for="nilai_perolehan" class="block text-sm font-medium text-gray-700 mb-1">Nilai Perolehan (Rp) *</label>
                        <input type="number" id="nilai_perolehan" name="nilai_perolehan" value="{{ old('nilai_perolehan') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            min="0" step="0.01" required>
                        @error('nilai_perolehan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kondisi -->
                    <div class="mb-4">
                        <label for="kondisi" class="block text-sm font-medium text-gray-700 mb-1">Kondisi *</label>
                        <select id="kondisi" name="kondisi"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Pilih Kondisi</option>
                            @foreach($kondisiList as $kondisi)
                                <option value="{{ $kondisi }}" {{ old('kondisi') == $kondisi ? 'selected' : '' }}>{{ $kondisi }}</option>
                            @endforeach
                        </select>
                        @error('kondisi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status_penggunaan" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                        <select id="status_penggunaan" name="status_penggunaan"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Pilih Status</option>
                            @foreach($statusList as $status)
                                <option value="{{ $status }}" {{ old('status_penggunaan') == $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status_penggunaan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Row 2 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                <!-- Column 1 -->
                <div>
                    <!-- Lokasi -->
                    <div class="mb-4">
                        <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-1">Lokasi *</label>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('lokasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Penanggung Jawab -->
                    <div class="mb-4">
                        <label for="penanggung_jawab" class="block text-sm font-medium text-gray-700 mb-1">Penanggung Jawab *</label>
                        <input type="text" id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('penanggung_jawab')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Column 2 -->
                <div>
                    <!-- Nomor Register -->
                    <div class="mb-4">
                        <label for="nomor_register" class="block text-sm font-medium text-gray-700 mb-1">Nomor Register</label>
                        <input type="text" id="nomor_register" name="nomor_register" value="{{ old('nomor_register') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('nomor_register')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Foto Barang -->
                    <div class="mb-4">
                        <label for="foto_barang" class="block text-sm font-medium text-gray-700 mb-1">Foto Barang</label>
                        <input type="file" id="foto_barang" name="foto_barang"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            accept="image/jpeg,image/png">
                        @error('foto_barang')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Vehicle Specific Fields (Conditional) -->
            <div id="vehicleFields" class="hidden mt-6 border-t pt-6">
                <h3 class="text-lg font-medium mb-4">Informasi Kendaraan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- No Polisi -->
                    <div class="mb-4">
                        <label for="no_polisi" class="block text-sm font-medium text-gray-700 mb-1">Nomor Polisi</label>
                        <input type="text" id="no_polisi" name="no_polisi" value="{{ old('no_polisi') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('no_polisi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No Rangka -->
                    <div class="mb-4">
                        <label for="no_rangka" class="block text-sm font-medium text-gray-700 mb-1">Nomor Rangka</label>
                        <input type="text" id="no_rangka" name="no_rangka" value="{{ old('no_rangka') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('no_rangka')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No Mesin -->
                    <div class="mb-4">
                        <label for="no_mesin" class="block text-sm font-medium text-gray-700 mb-1">Nomor Mesin</label>
                        <input type="text" id="no_mesin" name="no_mesin" value="{{ old('no_mesin') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('no_mesin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No BPKB -->
                    <div class="mb-4">
                        <label for="no_bpkb" class="block text-sm font-medium text-gray-700 mb-1">Nomor BPKB</label>
                        <input type="text" id="no_bpkb" name="no_bpkb" value="{{ old('no_bpkb') }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('no_bpkb')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('bmn.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded mr-2 hover:bg-gray-400">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan Data BMN
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Show/hide vehicle fields based on jenis_bmn selection
    document.getElementById('jenis_bmn').addEventListener('change', function() {
        const vehicleFields = document.getElementById('vehicleFields');
        if (this.value === 'Kendaraan') {
            vehicleFields.classList.remove('hidden');
        } else {
            vehicleFields.classList.add('hidden');
        }
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const jenisBmn = document.getElementById('jenis_bmn').value;
        const vehicleFields = document.getElementById('vehicleFields');
        if (jenisBmn === 'Kendaraan') {
            vehicleFields.classList.remove('hidden');
        }
    });
</script>
@endsection