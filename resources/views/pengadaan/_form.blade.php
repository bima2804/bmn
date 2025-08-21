{{-- resources/views/pages/pengadaan/_form.blade.php --}}
@php
    $old = old();
    $pengadaan = $pengadaan ?? null;
@endphp

<!-- Berita Acara Section -->
<div class="border-b border-gray-200 pb-4">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Berita Acara</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="nomor_ba" class="block text-sm font-medium text-gray-700 mb-1">Nomor BA</label>
            <input type="text" id="nomor_ba" name="nomor_ba" 
                   value="{{ $old['nomor_ba'] ?? $pengadaan->nomor_ba ?? '' }}" 
                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" readonly>
        </div>
        <div>
            <label for="tanggal_pengadaan" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengadaan</label>
            <input type="date" id="tanggal_pengadaan" name="tanggal_pengadaan" 
                   value="{{ $old['tanggal_pengadaan'] ?? ($pengadaan->tanggal_pengadaan->format('Y-m-d') ?? date('Y-m-d')) }}" 
                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>
    </div>
</div>

<!-- Barang Section -->
<div class="border-b border-gray-200 pb-4">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Detail Barang</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="jenis_barang" class="block text-sm font-medium text-gray-700 mb-1">Jenis Barang</label>
            <select id="jenis_barang" name="jenis_barang" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">-- Pilih Jenis Barang --</option>
                @foreach(['Elektronik', 'Furniture', 'Kendaraan', 'Alat Tulis Kantor', 'Lainnya'] as $jenis)
                    <option value="{{ $jenis }}" 
                        {{ ($old['jenis_barang'] ?? $pengadaan->jenis_barang ?? '') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach
            </select>
            @error('jenis_barang')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Unit</label>
            <input type="number" id="jumlah" name="jumlah" min="1" 
                   value="{{ $old['jumlah'] ?? $pengadaan->jumlah ?? '' }}" 
                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            @error('jumlah')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="md:col-span-2">
            <label for="spesifikasi" class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi Barang</label>
            <textarea id="spesifikasi" name="spesifikasi" rows="3" 
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ $old['spesifikasi'] ?? $pengadaan->spesifikasi ?? '' }}</textarea>
        </div>
    </div>
</div>

<!-- Nilai Pengadaan Section -->
<div class="border-b border-gray-200 pb-4">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Nilai Pengadaan</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="nilai_pengadaan" class="block text-sm font-medium text-gray-700 mb-1">Total Nilai (Rp)</label>
            <input type="text" id="nilai_pengadaan" name="nilai_pengadaan" 
                   value="{{ isset($old['nilai_pengadaan']) ? number_format($old['nilai_pengadaan'], 0, ',', '.') : (isset($pengadaan->nilai_pengadaan) ? number_format($pengadaan->nilai_pengadaan, 0, ',', '.') : '') }}" 
                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            @error('nilai_pengadaan')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="sumber_dana" class="block text-sm font-medium text-gray-700 mb-1">Sumber Dana</label>
            <select id="sumber_dana" name="sumber_dana" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">-- Pilih Sumber Dana --</option>
                @foreach(['APBN', 'APBD', 'Hibah', 'Lainnya'] as $sumber)
                    <option value="{{ $sumber }}" 
                        {{ ($old['sumber_dana'] ?? $pengadaan->sumber_dana ?? '') == $sumber ? 'selected' : '' }}>
                        {{ $sumber }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<!-- Dokumen Section -->
<div>
    <h3 class="text-lg font-medium text-gray-900 mb-4">Dokumen Pendukung</h3>
    <div class="space-y-6">
        <div>
            <label for="dokumen_ba" class="block text-sm font-medium text-gray-700 mb-1">Berita Acara (PDF)</label>
            @if(isset($pengadaan) && $pengadaan->dokumen_ba)
                <div class="mb-2">
                    <a href="{{ asset('storage/'.$pengadaan->dokumen_ba) }}" target="_blank" class="text-blue-600 hover:text-blue-800 inline-flex items-center">
                        <i class="fas fa-file-pdf mr-1"></i> Lihat dokumen saat ini
                    </a>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="hapus_dokumen" name="hapus_dokumen" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="hapus_dokumen" class="ml-2 block text-sm text-gray-700">Hapus dokumen saat ini</label>
                </div>
            @endif
            <input type="file" id="dokumen_ba" name="dokumen_ba" accept=".pdf" 
                   class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="mt-1 text-xs text-gray-500">Format PDF, maksimal 5MB</p>
            @error('dokumen_ba')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
            <textarea id="keterangan" name="keterangan" rows="3" 
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ $old['keterangan'] ?? $pengadaan->keterangan ?? '' }}</textarea>
        </div>
    </div>
</div>