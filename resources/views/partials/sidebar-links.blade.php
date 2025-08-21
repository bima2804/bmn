@auth
    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('dashboard')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-tachometer-alt mr-3 flex-shrink-0 @if(request()->routeIs('dashboard')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Dashboard
    </a>

    @can('admin')
    <!-- Manajemen User -->
    <a href="{{ route('users.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('users.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-users mr-3 flex-shrink-0 @if(request()->routeIs('users.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Manajemen User
    </a>
    @endcan

    <!-- BMN -->
    <a href="{{ route('bmn.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('bmn.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-boxes mr-3 flex-shrink-0 @if(request()->routeIs('bmn.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Master BMN
    </a>

    <!-- Master Pegawai -->
    <a href="{{ route('pegawai.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('pegawai.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
    <i class="fas fa-users-cog mr-3 flex-shrink-0 @if(request()->routeIs('pegawai.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
    Master Pegawai
    </a>

    <!-- Pengadaan -->
    <a href="{{ route('pengadaan.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('pengadaan.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-shopping-cart mr-3 flex-shrink-0 @if(request()->routeIs('pengadaan.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Pengadaan
    </a>

    <!-- Distribusi -->
    <a href="{{ route('distribusi.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('distribusi.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-truck mr-3 flex-shrink-0 @if(request()->routeIs('distribusi.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Distribusi
    </a>

    <!-- Pemakaian -->
    <a href="{{ route('pemakaian.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('pemakaian.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-hand-holding mr-3 flex-shrink-0 @if(request()->routeIs('pemakaian.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Pemakaian
    </a>

    <!-- Pengembalian -->
    <a href="{{ route('pengembalian.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('pengembalian.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-undo mr-3 flex-shrink-0 @if(request()->routeIs('pengembalian.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Pengembalian
    </a>

    <!-- Penghapusan -->
    <a href="{{ route('penghapusan.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('penghapusan.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-trash-alt mr-3 flex-shrink-0 @if(request()->routeIs('penghapusan.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Penghapusan
    </a>
    

    <!-- Profil -->
    <a href="{{ route('profile.edit') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md @if(request()->routeIs('profile.*')) bg-primary-50 text-primary-600 @else text-gray-600 hover:text-gray-900 hover:bg-gray-50 @endif">
        <i class="fas fa-user-circle mr-3 flex-shrink-0 @if(request()->routeIs('profile.*')) text-primary-500 @else text-gray-400 group-hover:text-gray-500 @endif"></i>
        Profil
    </a>
@endauth