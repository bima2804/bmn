@extends('layouts.app')

@section('title', 'Tambah Distribusi Baru')

@section('content')
<div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="flex mb-6">
        <ol class="inline-flex items-center space-x-2 text-sm">
            <li>
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-blue-500 flex items-center">
                    <i class="fas fa-home mr-1.5"></i> Dashboard
                </a>
            </li>
            <li class="text-gray-500">
                <i class="fas fa-chevron-right mx-2"></i>
                <a href="{{ route('distribusi.index') }}" class="text-gray-600 hover:text-blue-500">Distribusi</a>
            </li>
            <li class="text-gray-500">
                <i class="fas fa-chevron-right mx-2"></i>
                <span>Tambah Baru</span>
            </li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-gray-800">Form Distribusi Barang</h1>
        <p class="text-gray-500 mt-1">Lengkapi formulir berikut untuk mencatat distribusi barang</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('distribusi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 space-y-6">
                <!-- Grid Layout -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tanggal Distribusi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Distribusi</label>
                        <input type="date" name="tanggal_distribusi" 
                               class="w-full border border-gray-200 rounded-md py-2 px-3 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm"
                               value="{{ old('tanggal_distribusi', date('Y-m-d')) }}"
                               required>
                    </div>

                    <!-- Barang -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Barang</label>
                        <select name="bmn_id" 
                                class="w-full border border-gray-200 rounded-md py-2 px-3 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm"
                                required>
                            <option value="">Pilih Barang</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('bmn_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_barang }} ({{ $item->kode_barang }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lokasi Tujuan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Tujuan</label>
                        <select name="lokasi_tujuan_id" 
                                class="w-full border border-gray-200 rounded-md py-2 px-3 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm"
                                required>
                            <option value="">Pilih Lokasi</option>
                            @foreach($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" {{ old('lokasi_tujuan_id') == $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Penerima -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penerima</label>
                        <select name="penerima_id" 
                                class="w-full border border-gray-200 rounded-md py-2 px-3 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm"
                                required>
                            <option value="">Pilih Penerima</option>
                            @foreach($nama as $nama_penerima)
                                <option value="{{ $nama_penerima->nip }}" {{ old('penerima_id') == $nama_penerima->nip ? 'selected' : '' }}>
                                {{ $nama_penerima->nama }} ({{ $nama_penerima->nip }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Signature Field -->
                <div class="pt-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanda Tangan Penerima</label>
                    <div class="border border-gray-200 rounded-md p-4 bg-gray-50">
                        <div id="signature-pad" class="signature-pad">
                            <canvas class="border border-gray-300 rounded bg-white w-full" 
                                    style="touch-action: none; height: 200px;"></canvas>
                        </div>
                        <input type="hidden" name="tanda_tangan" id="tanda_tangan">
                        <div class="flex justify-between mt-3">
                            <button type="button" id="clear-signature" 
                                    class="text-sm text-gray-600 hover:text-red-500">
                                <i class="fas fa-undo mr-1"></i> Bersihkan
                            </button>
                            <button type="button" id="save-signature" 
                                    class="text-sm text-blue-600 hover:text-blue-800">
                                <i class="fas fa-check mr-1"></i> Simpan Tanda Tangan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                              class="w-full border border-gray-200 rounded-md py-2 px-3 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('keterangan') }}</textarea>
                </div>

                <!-- Dokumen Pendukung -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dokumen Pendukung</label>
                    <div class="flex items-center">
                        <label for="dokumen" class="cursor-pointer">
                            <span class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 flex items-center">
                                <i class="fas fa-cloud-upload-alt mr-2"></i> Pilih File
                            </span>
                            <input type="file" name="dokumen" id="dokumen" class="hidden">
                        </label>
                        <span id="file-name" class="ml-3 text-sm text-gray-500">Belum ada file dipilih</span>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Format: PDF, JPG, PNG (Maks. 2MB)</p>
                </div>
            </div>

            <!-- Form Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('distribusi.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    Simpan Distribusi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<!-- Signature Pad JS -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Signature Pad
        const canvas = document.querySelector("canvas");
        const signaturePad = new SignaturePad(canvas);
        
        // Adjust canvas size
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        // Clear button
        document.getElementById('clear-signature').addEventListener('click', function() {
            signaturePad.clear();
            document.getElementById('tanda_tangan').value = '';
        });

        // Save button
        document.getElementById('save-signature').addEventListener('click', function() {
            if (signaturePad.isEmpty()) {
                alert('Silahkan beri tanda tangan terlebih dahulu');
            } else {
                document.getElementById('tanda_tangan').value = signaturePad.toDataURL();
                alert('Tanda tangan berhasil disimpan');
            }
        });

        // File input display
        document.getElementById('dokumen').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
            document.getElementById('file-name').textContent = fileName;
        });
    });
</script>
@endpush

<style>
    .signature-pad {
        position: relative;
    }
    canvas {
        width: 100%;
        height: 200px;
        background-color: white;
    }
</style>
@endsection