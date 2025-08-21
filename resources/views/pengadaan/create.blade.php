@extends('layouts.app')

@section('title', 'Tambah Pengadaan Baru')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Tambah Pengadaan BMN</h1>
                    <p class="mt-1 text-sm text-gray-500">Lengkapi formulir untuk mencatat pengadaan barang baru</p>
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
                            <a href="{{ route('pengadaan.index') }}" class="text-gray-400 hover:text-blue-500 text-sm">
                                Pengadaan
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
            <form action="{{ route('pengadaan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Form Sections -->
                <div class="space-y-8 divide-y divide-gray-200 p-8">
                    <!-- Contract Information Section -->
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-file-contract text-sm"></i>
                                </span>
                                Informasi Kontrak
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Detail kontrak pengadaan barang</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Contract Number -->
                            <div class="col-span-1">
                                <label for="nomor_kontrak" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kontrak</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-hashtag text-gray-400"></i>
                                    </div>
                                    <input type="text" id="nomor_kontrak" name="nomor_kontrak" 
                                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5"
                                           placeholder="CONTRACT/2023/XXX">
                                </div>
                            </div>

                            <!-- Contract Date -->
                            <div class="col-span-1">
                                <label for="tanggal_kontrak" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kontrak</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="far fa-calendar-alt text-gray-400"></i>
                                    </div>
                                    <input type="date" id="tanggal_kontrak" name="tanggal_kontrak" 
                                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5">
                                </div>
                            </div>

                            <!-- Contract Value -->
                            <div class="col-span-1">
                                <label for="nilai_kontrak" class="block text-sm font-medium text-gray-700 mb-1">Nilai Kontrak</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input type="text" id="nilai_kontrak" name="nilai_kontrak" 
                                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-12 sm:text-sm border-gray-300 rounded-md py-2.5"
                                           placeholder="0,00">
                                </div>
                            </div>

                            <!-- Vendor -->
                            <div class="col-span-1">
                                <label for="vendor" class="block text-sm font-medium text-gray-700 mb-1">Vendor/Penyedia</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-building text-gray-400"></i>
                                    </div>
                                    <input type="text" id="vendor" name="vendor" 
                                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5"
                                           placeholder="Nama vendor">
                                </div>
                            </div>

                            <!-- Contract Document -->
                            <div class="col-span-2">
                                <label for="dokumen_kontrak" class="block text-sm font-medium text-gray-700 mb-1">Dokumen Kontrak</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                    <div class="space-y-1 text-center">
                                        <div class="flex text-sm text-gray-600">
                                            <label for="dokumen_kontrak" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                <span>Upload file PDF</span>
                                                <input id="dokumen_kontrak" name="dokumen_kontrak" type="file" accept=".pdf" class="sr-only">
                                            </label>
                                            <p class="pl-1">atau drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PDF maksimal 5MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Information Section -->
                    <div class="pt-8 space-y-6">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-truck text-sm"></i>
                                </span>
                                Informasi Penerimaan
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Detail penerimaan dan serah terima barang</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- BST Number -->
                            <div class="col-span-1">
                                <label for="nomor_bst" class="block text-sm font-medium text-gray-700 mb-1">Nomor Berita Acara</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-file-signature text-gray-400"></i>
                                    </div>
                                    <input type="text" id="nomor_bst" name="nomor_bst" 
                                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5"
                                           placeholder="BST/2023/XXX">
                                </div>
                            </div>

                            <!-- Delivery Date -->
                            <div class="col-span-1">
                                <label for="tanggal_serah_terima" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Serah Terima</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="far fa-calendar-check text-gray-400"></i>
                                    </div>
                                    <input type="date" id="tanggal_serah_terima" name="tanggal_serah_terima" 
                                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2.5">
                                </div>
                            </div>

                            <!-- BST Document -->
                            <div class="col-span-2">
                                <label for="dokumen_bst" class="block text-sm font-medium text-gray-700 mb-1">Dokumen Berita Acara</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                    <div class="space-y-1 text-center">
                                        <div class="flex text-sm text-gray-600">
                                            <label for="dokumen_bst" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                <span>Upload file PDF</span>
                                                <input id="dokumen_bst" name="dokumen_bst" type="file" accept=".pdf" class="sr-only">
                                            </label>
                                            <p class="pl-1">atau drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PDF maksimal 5MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item List Section -->
                    <div class="pt-8 space-y-6">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-boxes text-sm"></i>
                                </span>
                                Daftar Barang
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Tambahkan barang yang diadakan</p>
                        </div>

                        <div class="space-y-4" id="items-container">
                            <!-- Item will be added here dynamically -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Barang</label>
                                        <input type="text" name="items[0][kode_barang]" 
                                               class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                                               placeholder="Kode BMN">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
                                        <input type="text" name="items[0][nama_barang]" 
                                               class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                                               placeholder="Nama barang">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Merk/Tipe</label>
                                        <input type="text" name="items[0][merk]" 
                                               class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                                               placeholder="Merk barang">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                                        <input type="number" name="items[0][jumlah]" 
                                               class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                                               placeholder="0" min="1">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Perolehan</label>
                                        <input type="number" name="items[0][tahun_perolehan]" 
                                               class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                                               placeholder="2023" min="2000" max="2099">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Satuan</label>
                                        <input type="text" name="items[0][nilai_satuan]" 
                                               class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                                               placeholder="Rp 0,00">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                                        <select name="items[0][kondisi]" 
                                                class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3">
                                            <option value="baik">Baik</option>
                                            <option value="rusak_ringan">Rusak Ringan</option>
                                            <option value="rusak_berat">Rusak Berat</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="add-item" 
                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-plus-circle mr-2"></i> Tambah Barang
                        </button>
                    </div>
                </div>

                <!-- Form Footer -->
                <div class="px-8 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('pengadaan.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-times mr-2"></i> Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan Pengadaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Format currency input
    document.getElementById('nilai_kontrak').addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        e.target.value = new Intl.NumberFormat('id-ID').format(value);
    });

    // Add new item form
    let itemCount = 1;
    document.getElementById('add-item').addEventListener('click', function() {
        itemCount++;
        const newItem = document.createElement('div');
        newItem.className = 'border border-gray-200 rounded-lg p-4 mt-4';
        newItem.innerHTML = `
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-medium text-gray-700">Barang #${itemCount}</span>
                <button type="button" class="text-red-500 hover:text-red-700 remove-item">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Barang</label>
                    <input type="text" name="items[${itemCount}][kode_barang]" 
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                           placeholder="Kode BMN">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
                    <input type="text" name="items[${itemCount}][nama_barang]" 
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                           placeholder="Nama barang">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Merk/Tipe</label>
                    <input type="text" name="items[${itemCount}][merk]" 
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                           placeholder="Merk barang">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                    <input type="number" name="items[${itemCount}][jumlah]" 
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                           placeholder="0" min="1">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Perolehan</label>
                    <input type="number" name="items[${itemCount}][tahun_perolehan]" 
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                           placeholder="2023" min="2000" max="2099">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Satuan</label>
                    <input type="text" name="items[${itemCount}][nilai_satuan]" 
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3"
                           placeholder="Rp 0,00">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                    <select name="items[${itemCount}][kondisi]" 
                            class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3">
                        <option value="baik">Baik</option>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>
            </div>
        `;
        document.getElementById('items-container').appendChild(newItem);
    });

    // Remove item
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
            e.target.closest('.border').remove();
        }
    });

    // Format all currency inputs
    document.addEventListener('input', function(e) {
        if (e.target.name && e.target.name.includes('[nilai_satuan]')) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            e.target.value = new Intl.NumberFormat('id-ID').format(value);
        }
    });
</script>
@endpush