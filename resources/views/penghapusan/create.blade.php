@extends('layouts.app')

@section('title', 'Tambah Penghapusan BMN')

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden p-6 max-w-4xl mx-auto">
    <!-- Header Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Form Tambah Penghapusan BMN
        </h2>
        <p class="text-gray-600 mt-1">Isi form berikut untuk mencatat penghapusan barang inventaris</p>
    </div>

    <!-- Form Section -->
    <form action="{{ route('penghapusan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <!-- Barang Section -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700">
                <span class="text-red-500">*</span> Pilih Barang
            </label>
            <select name="item_id" class="form-select w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('item_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_barang }} ({{ $item->kode }})
                    </option>
                @endforeach
            </select>
            @error('item_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tanggal Section -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700">
                <span class="text-red-500">*</span> Tanggal Penghapusan
            </label>
            <div class="relative">
                <input type="date" name="tanggal_penghapusan" value="{{ old('tanggal_penghapusan') }}" 
                       class="form-input w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('tanggal_penghapusan') border-red-500 @enderror" required>
                @error('tanggal_penghapusan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Alasan Section -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700">
                <span class="text-red-500">*</span> Alasan Penghapusan
            </label>
            <textarea name="alasan" rows="3" 
                      class="form-textarea w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('alasan') border-red-500 @enderror"
                      placeholder="Contoh: Rusak berat, sudah tidak berfungsi, dll." required>{{ old('alasan') }}</textarea>
            @error('alasan')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- File Upload Section -->
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700">
                SK Penghapusan (PDF/DOC/DOCX)
            </label>
            <div class="mt-1 flex items-center">
                <label for="sk_penghapusan" class="cursor-pointer">
                    <div class="flex items-center px-4 py-2 bg-white rounded-lg border border-gray-300 shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span id="file-name">Pilih file</span>
                    </div>
                    <input id="sk_penghapusan" name="sk_penghapusan" type="file" class="sr-only" accept=".pdf,.doc,.docx">
                </label>
            </div>
            @error('sk_penghapusan')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="text-xs text-gray-500 mt-1">Format: PDF, DOC, DOCX (Maks. 2MB)</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('penghapusan.index') }}" class="btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Batal
            </a>
            <button type="submit" class="btn-indigo">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Data
            </button>
        </div>
    </form>
</div>

<style>
    .btn-indigo {
        @apply inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150;
    }
    .btn-secondary {
        @apply inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150;
    }
</style>

<script>
    // Show selected file name
    document.getElementById('sk_penghapusan').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file';
        document.getElementById('file-name').textContent = fileName;
    });
</script>
@endsection