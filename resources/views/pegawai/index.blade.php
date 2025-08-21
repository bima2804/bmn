@extends('layouts.app')

@section('page-title', 'Master Pegawai')
@section('page-description', 'Daftar seluruh pegawai')

@section('content')
<div class="px-4 py-5 sm:px-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-lg font-medium leading-6 text-gray-900">Daftar Pegawai</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Berikut adalah daftar seluruh pegawai yang terdaftar dalam sistem.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('pegawai.create') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i> Tambah Pegawai
            </a>
            <a href="{{ route('pegawai.export') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                <i class="fas fa-file-export mr-2"></i> Export
            </a>
        </div>
    </div>
</div>

@if(session('import_result'))
<div class="mb-4 p-4 bg-{{ session('imported_count') > 0 ? 'green' : 'red' }}-100 border border-{{ session('imported_count') > 0 ? 'green' : 'red' }}-400 text-{{ session('imported_count') > 0 ? 'green' : 'red' }}-700 rounded">
    {{ session('import_result') }}
</div>
@endif

@if(session('import_errors') && count(session('import_errors')))
<div class="mb-4 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded">
    <h4 class="font-bold">Detail Error:</h4>
    <ul class="list-disc pl-5">
        @foreach(session('import_errors') as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Search and Import Section -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <!-- Search Form -->
    <div class="bg-white shadow-sm rounded-lg p-4">
        <form action="{{ route('pegawai.index') }}" method="GET">
            <div class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" 
                       placeholder="Cari NIP/Nama/Jabatan...">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
                @if(request('search'))
                <a href="{{ route('pegawai.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i> Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Import Form -->
    <div class="bg-white shadow-sm rounded-lg p-4">
        <form action="{{ route('pegawai.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex items-center gap-2">
                <input type="file" name="file" class="block w-full text-sm text-gray-500
                      file:mr-4 file:py-2 file:px-4
                      file:rounded-md file:border-0
                      file:text-sm file:font-semibold
                      file:bg-blue-50 file:text-blue-700
                      hover:file:bg-blue-100" accept=".csv" required>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors duration-200">
                    <i class="fas fa-file-import mr-2"></i> Import
                </button>
            </div>
            <p class="mt-1 text-xs text-gray-500">Format file harus CSV dengan kolom: NIP, NAMA, JABATAN, UNIT_KERJA</p>
        </form>
    </div>
</div>

<div class="overflow-x-auto bg-white rounded-lg shadow-sm">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-blue-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">
                    <a href="{{ route('pegawai.index', ['sort' => 'nip', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}">
                        NIP
                        @if(request('sort') == 'nip')
                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1"></i>
                        @endif
                    </a>
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">
                    <a href="{{ route('pegawai.index', ['sort' => 'nama', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}">
                        Nama
                        @if(request('sort') == 'nama')
                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1"></i>
                        @endif
                    </a>
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">
                    <a href="{{ route('pegawai.index', ['sort' => 'jabatan', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}">
                        Jabatan
                        @if(request('sort') == 'jabatan')
                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1"></i>
                        @endif
                    </a>
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">
                    <a href="{{ route('pegawai.index', ['sort' => 'unit_kerja', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}">
                        Tim Kerja
                        @if(request('sort') == 'unit_kerja')
                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1"></i>
                        @endif
                    </a>
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($pegawai as $item)
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->nip }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->nama }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->jabatan }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->unit_kerja }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex space-x-2">
                        <a href="{{ route('pegawai.show', $item->id) }}" class="text-blue-600 hover:text-blue-900 transition-colors duration-200" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('pegawai.edit', $item->id) }}" class="text-yellow-600 hover:text-yellow-900 transition-colors duration-200" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('pegawai.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 transition-colors duration-200" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                    @if(request('search'))
                        Tidak ditemukan pegawai dengan kata kunci "{{ request('search') }}"
                    @else
                        Tidak ada data pegawai
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="px-4 py-4 sm:px-6 bg-gray-50 rounded-b-lg">
    {{ $pegawai->appends(request()->query())->links() }}
</div>
@endsection