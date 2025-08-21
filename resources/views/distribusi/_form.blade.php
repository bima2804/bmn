@php
    $old = old();
    $kondisiOptions = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'];
@endphp

<div class="space-y-4">
    <!-- Informasi Barang -->
    <div class="border-b border-gray-200 pb-4">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Barang</h3>
        
        <div class="mb-4">
            <label class="block mb-1 font-medium">Nama Barang</label>
            <select name="item_id" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}"
                        {{ ($old['item_id'] ?? ($distribusi->item_id ?? '')) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_barang }} (SN: {{ $item->serial_number ?? '-' }})
                    </option>
                @endforeach
            </select>
            @error('item_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Kondisi Barang</label>
            <select name="kondisi" class="w-full border px-3 py-2 rounded" required>
                @foreach($kondisiOptions as $value => $label)
                    <option value="{{ $value }}"
                        {{ ($old['kondisi'] ?? ($distribusi->kondisi ?? 'baik')) == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('kondisi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Informasi Distribusi -->
    <div class="border-b border-gray-200 pb-4">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Distribusi</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block mb-1 font-medium">Tanggal Distribusi</label>
                <input 
                    type="date" 
                    name="tanggal_distribusi" 
                    class="w-full border px-3 py-2 rounded"
                    value="{{ old('tanggal_distribusi', $distribusi->tanggal_distribusi ? $distribusi->tanggal_distribusi->format('Y-m-d') : date('Y-m-d')) }}"
                    required
                >
                @error('tanggal_distribusi') 
                    <p class="text-red-600 text-sm">{{ $message }}</p> 
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Lokasi Tujuan</label>
                <select name="lokasi_tujuan_id" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}"
                            {{ ($old['lokasi_tujuan_id'] ?? ($distribusi->lokasi_tujuan_id ?? '')) == $lokasi->id ? 'selected' : '' }}>
                            {{ $lokasi->nama_lokasi }}
                        </option>
                    @endforeach
                </select>
                @error('lokasi_tujuan_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Penerima Barang</label>
            <input 
                type="text" 
                name="penerima" 
                class="w-full border px-3 py-2 rounded"
                value="{{ $old['penerima'] ?? ($distribusi->penerima ?? '') }}"
                required
                placeholder="Nama lengkap penerima barang"
            >
            @error('penerima') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Dokumen Pendukung -->
    <div class="border-b border-gray-200 pb-4">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Dokumen Pendukung</h3>
        
        <div class="mb-4">
            <label class="block mb-1 font-medium">Berita Acara (PDF)</label>
            @if(isset($distribusi) && $distribusi->dokumen_ba)
                <div class="mb-2">
                    <a href="{{ asset('storage/'.$distribusi->dokumen_ba) }}" 
                       class="text-blue-600 hover:underline" target="_blank">
                        Lihat Berita Acara
                    </a>
                </div>
            @endif
            <input type="file" name="dokumen_ba" class="w-full" accept=".pdf">
            @error('dokumen_ba') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Tanda Tangan Penerima</label>
            @if(isset($distribusi) && $distribusi->tanda_tangan)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$distribusi->tanda_tangan) }}" 
                         class="max-w-xs border" alt="Tanda Tangan">
                </div>
            @endif
            <input type="hidden" name="tanda_tangan" id="signature-data">
            <div id="signature-pad" class="border rounded" style="height: 200px;"></div>
            <button type="button" id="clear-signature" 
                    class="mt-2 px-3 py-1 bg-gray-200 rounded">
                Hapus Tanda Tangan
            </button>
            @error('tanda_tangan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Catatan -->
    <div class="mb-4">
        <label class="block mb-1 font-medium">Catatan (Opsional)</label>
        <textarea 
            name="catatan" 
            class="w-full border px-3 py-2 rounded"
            placeholder="Catatan tambahan mengenai distribusi ini"
        >{{ $old['catatan'] ?? ($distribusi->catatan ?? '') }}</textarea>
        @error('catatan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature-pad.css">
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature-pad.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('signature-pad');
            const signaturePad = new SignaturePad(canvas);
            
            document.getElementById('clear-signature').addEventListener('click', function() {
                signaturePad.clear();
            });
            
            document.querySelector('form').addEventListener('submit', function() {
                if (!signaturePad.isEmpty()) {
                    document.getElementById('signature-data').value = signaturePad.toDataURL();
                }
            });
        });
    </script>
@endsection