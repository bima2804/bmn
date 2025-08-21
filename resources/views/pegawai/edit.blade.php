@extends('layouts.app')

@section('page-title', 'Edit Data Pegawai')

@section('content')
<div class="px-4 py-5 sm:px-6">
    <h3 class="text-lg font-medium leading-6 text-gray-900">Edit Data Pegawai</h3>
    <p class="mt-1 max-w-2xl text-sm text-gray-500">Perbarui data pegawai berikut.</p>
</div>

<div class="px-4 py-5 sm:p-6">
    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
            <div class="sm:col-span-3">
                <label for="nip" class="block text-sm font-medium text-gray-700">NIP</label>
                <input type="text" name="nip" id="nip" autocomplete="nip" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" value="{{ old('nip', $pegawai->nip) }}" required>
            </div>

            <div class="sm:col-span-3">
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" autocomplete="nama" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" value="{{ old('nama', $pegawai->nama) }}" required>
            </div>

            <div class="sm:col-span-3">
                <label for="jabatan" class="block text-sm font-medium text-gray-700">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan" autocomplete="jabatan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" value="{{ old('jabatan', $pegawai->jabatan) }}" required>
            </div>

            <div class="sm:col-span-3">
                <label for="unit_kerja" class="block text-sm font-medium text-gray-700">Tim Kerja</label>
                <input type="text" name="unit_kerja" id="unit_kerja" autocomplete="unit_kerja" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" value="{{ old('unit_kerja', $pegawai->unit_kerja) }}" required>
            </div>

            <div class="sm:col-span-3">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" autocomplete="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" value="{{ old('email', $pegawai->email) }}" required>
            </div>

            <div class="sm:col-span-3">
                <label for="no_hp" class="block text-sm font-medium text-gray-700">No. HP</label>
                <input type="tel" name="no_hp" id="no_hp" autocomplete="no_hp" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" value="{{ old('no_hp', $pegawai->no_hp) }}" required>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('pegawai.index') }}" class="rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 mr-3">
                Batal
            </a>
            <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-primary-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection