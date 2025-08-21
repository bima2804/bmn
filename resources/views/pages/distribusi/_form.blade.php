<!-- resources/views/pages/distribusi/_form.blade.php -->
@php
    $old = old();
    $distribusi = $distribusi ?? null;
@endphp

<div class="space-y-6">
    <!-- Informasi Barang -->
    <div class="border-b border-gray-200 pb-4">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Barang</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="item_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Barang</label>
                <select id="item_id" name="item_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" 
                            {{ ($old['item_id'] ?? ($distribusi->item_id ?? '')) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_barang }} ({{ $item->kode_barang }})
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="tanggal_distribusi" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Distribusi</label>
                <input type="date" id="tanggal_distribusi" name="tanggal_distribusi" 
                       value="{{ $old['tanggal_distribusi'] ?? ($distribusi->tanggal_distribusi->format('Y-m-d') ?? date('Y-m-d')) }}" 
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                @error('tanggal_distribusi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Informasi Distribusi -->
    <div class="border-b border-gray-200 pb-4">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Distribusi</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="lokasi_tujuan_id" class="block text-sm font-medium text-gray-700 mb-1">Lokasi Tujuan</label>
                <select id="lokasi_tujuan_id" name="lokasi_tujuan_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" 
                            {{ ($old['lokasi_tujuan_id'] ?? ($distribusi->lokasi_tujuan_id ?? '')) == $lokasi->id ? 'selected' : '' }}>
                            {{ $lokasi->nama_lokasi }}
                        </option>
                    @endforeach
                </select>
                @error('lokasi_tujuan_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="penerima" class="block text-sm font-medium text-gray-700 mb-1">Penerima</label>
                <input type="text" id="penerima" name="penerima" 
                       value="{{ $old['penerima'] ?? $distribusi->penerima ?? '' }}" 
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                @error('penerima')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Dokumen Pendukung -->
    <div class="border-b border-gray-200 pb-4">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Dokumen Pendukung</h3>
        <div class="space-y-6">
            <div>
                <label for="dokumen_ba" class="block text-sm font-medium text-gray-700 mb-1">Berita Acara (PDF)</label>
                @if(isset($distribusi) && $distribusi->dokumen_ba)
                    <div class="mb-2">
                        <a href="{{ asset('storage/'.$distribusi->dokumen_ba) }}" target="_blank" class="text-blue-600 hover:underline">
                            Lihat dokumen saat ini
                        </a>
                    </div>
                @endif
                <input type="file" id="dokumen_ba" name="dokumen_ba" accept=".pdf" 
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('dokumen_ba')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanda Tangan Penerima</label>
                <div id="signature-pad" class="border border-gray-300 rounded-md" style="width: 100%; height: 200px;"></div>
                <input type="hidden" id="tanda_tangan" name="tanda_tangan">
                <div class="mt-2 flex space-x-2">
                    <button type="button" id="clear-signature" class="px-3 py-1 bg-gray-200 rounded text-sm">Hapus</button>
                    @if(isset($distribusi) && $distribusi->tanda_tangan)
                        <span class="text-sm text-gray-500">Tanda tangan sudah ada</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Keterangan -->
    <div>
        <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3" 
                  class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ $old['catatan'] ?? $distribusi->catatan ?? '' }}</textarea>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.createElement('canvas');
        canvas.width = document.getElementById('signature-pad').offsetWidth;
        canvas.height = 200;
        document.getElementById('signature-pad').appendChild(canvas);
        
        const signaturePad = new SignaturePad(canvas);
        
        // Clear button
        document.getElementById('clear-signature').addEventListener('click', function() {
            signaturePad.clear();
            document.getElementById('tanda_tangan').value = '';
        });
        
        // Save signature before form submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function() {
            if (!signaturePad.isEmpty()) {
                document.getElementById('tanda_tangan').value = signaturePad.toDataURL();
            }
        });
        
        // Load existing signature if editing
        @if(isset($distribusi) && $distribusi->tanda_tangan)
            fetch("{{ asset('storage/'.$distribusi->tanda_tangan) }}")
                .then(res => res.blob())
                .then(blob => {
                    const reader = new FileReader();
                    reader.onload = function() {
                        const img = new Image();
                        img.onload = function() {
                            signaturePad.fromDataURL(reader.result);
                        };
                        img.src = reader.result;
                    };
                    reader.readAsDataURL(blob);
                });
        @endif
    });
</script>
@endpush