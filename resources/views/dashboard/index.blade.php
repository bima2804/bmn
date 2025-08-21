@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan Sistem Inventaris BMN')

@section('content')
<div class="min-h-full">
    <!-- Header -->
    <div class="pb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">Ringkasan Sistem Inventaris BMN</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">
        <!-- Total Barang Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md hover:border-blue-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-50 text-blue-600">
                        <i class="fas fa-boxes text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Barang</h3>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalItems }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pemakaian Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md hover:border-green-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-green-50 text-green-600">
                        <i class="fas fa-laptop text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Pemakaian</h3>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalPemakaian }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500" style="width: {{ min(100, ($totalPemakaian/$totalItems)*100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Distribusi Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md hover:border-indigo-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-indigo-50 text-indigo-600">
                        <i class="fas fa-truck text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Distribusi</h3>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalDistribusi }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500" style="width: {{ min(100, ($totalDistribusi/$totalItems)*100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pengembalian Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md hover:border-yellow-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-yellow-50 text-yellow-600">
                        <i class="fas fa-undo text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Pengembalian</h3>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalPengembalian }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-500" style="width: {{ min(100, ($totalPengembalian/$totalItems)*100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Penghapusan Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md hover:border-red-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-red-50 text-red-600">
                        <i class="fas fa-trash-alt text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">Total Penghapusan</h3>
                        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalPenghapusan }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500" style="width: {{ min(100, ($totalPenghapusan/$totalItems)*100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Dashboard Content -->
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Recent Activities -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-2">
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Aktivitas Terkini</h2>
            </div>
            <div class="divide-y divide-gray-100">
                <!-- Activity items would go here -->
                <div class="p-6 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start">
                        <div class="p-2 rounded-full bg-blue-50 text-blue-600 mr-4">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium">Barang XYZ didistribusikan ke Bagian Keuangan</p>
                            <p class="text-xs text-gray-500 mt-1">Oleh Admin • 2 jam yang lalu</p>
                        </div>
                    </div>
                </div>
                <!-- More activity items... -->
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Statistik Cepat</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Barang Tersedia</p>
                        <p class="text-xl font-semibold mt-1">{{ $totalItems - $totalPemakaian }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Persentase Penggunaan</p>
                        <div class="mt-2 flex items-center">
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full" 
                                     style="width: {{ ($totalPemakaian/$totalItems)*100 }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-700 ml-3">{{ round(($totalPemakaian/$totalItems)*100) }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection