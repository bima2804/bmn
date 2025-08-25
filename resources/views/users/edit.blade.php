    @extends('layouts.app')

@section('page-title', 'Edit User')

@section('content')
<div class="px-4 py-5 sm:px-6">
    <h3 class="text-lg leading-6 font-medium text-gray-900">
        Edit Data User
    </h3>
    <p class="mt-1 max-w-2xl text-sm text-gray-500">
        Silakan perbarui data user berikut.
    </p>
</div>

<div class="px-4 py-5 sm:p-6">
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
            <div class="sm:col-span-3">
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm" required>
            </div>

            <div class="sm:col-span-3">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm" required>
            </div>

            <div class="sm:col-span-3">
                <label for="unit_kerja" class="block text-sm font-medium text-gray-700">Tim Kerja</label>
                <select id="unit_kerja" name="unit_kerja" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm" required>
                    <option value="Administrator" {{ $user->unit_kerja == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                    <option value="Bidang Keuangan" {{ $user->unit_kerja == 'Bidang Keuangan' ? 'selected' : '' }}>Bidang Keuangan</option>
                    <option value="Bidang SDM" {{ $user->unit_kerja == 'Bidang SDM' ? 'selected' : '' }}>Bidang SDM</option>
                    <option value="Bidang Umum" {{ $user->unit_kerja == 'Bidang Umum' ? 'selected' : '' }}>Bidang Umum</option>
                    <option value="Bidang Teknologi" {{ $user->unit_kerja == 'Bidang Teknologi' ? 'selected' : '' }}>Bidang Teknologi</option>
                </select>
            </div>

            <div class="sm:col-span-3">
                <label for="nip" class="block text-sm font-medium text-gray-700">NIP</label>
                <input type="text" name="nip" id="nip" value="{{ old('nip', $user->nip) }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>

            <div class="sm:col-span-3">
                <label for="jabatan" class="block text-sm font-medium text-gray-700">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan', $user->jabatan) }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>

            <div class="sm:col-span-3">
                <label for="no_hp" class="block text-sm font-medium text-gray-700">No HP</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('users.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                Batal
            </a>
            <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection