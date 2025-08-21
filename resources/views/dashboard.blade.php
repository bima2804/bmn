@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard BMN</h1>
    </div>

    <!-- Statistik -->
    <div class="row">
        <!-- Total Barang -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Barang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBarang }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pemakaian -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pemakaian</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPemakaian }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Distribusi -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Distribusi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalDistribusi }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-truck fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pengembalian -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Pengembalian</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPengembalian }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Penghapusan -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Penghapusan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPenghapusan }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trash fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body text-center">
                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                        Quick Actions</div>
                    @can('admin')
                    <a href="{{ route('registrasi.create') }}" class="btn btn-sm btn-success mb-1">
                        <i class="fas fa-user-plus"></i> User
                    </a>
                    @endcan
                    <a href="{{ route('pengadaan') }}" class="btn btn-sm btn-primary mb-1">
                        <i class="fas fa-plus"></i> Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Utama -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Menu Utama</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <a href="{{ route('pengadaan') }}" class="btn btn-primary m-2">
                            <i class="fas fa-shopping-cart fa-2x"></i><br>
                            Pengadaan
                        </a>
                        <a href="{{ route('distribusi') }}" class="btn btn-success m-2">
                            <i class="fas fa-truck fa-2x"></i><br>
                            Distribusi
                        </a>
                        <a href="{{ route('pemakaian') }}" class="btn btn-info m-2">
                            <i class="fas fa-clipboard-list fa-2x"></i><br>
                            Pemakaian
                        </a>
                        <a href="{{ route('pengembalian') }}" class="btn btn-warning m-2">
                            <i class="fas fa-undo fa-2x"></i><br>
                            Pengembalian
                        </a>
                        @can('admin')
                        <a href="{{ route('registrasi.index') }}" class="btn btn-secondary m-2">
                            <i class="fas fa-users fa-2x"></i><br>
                            Manajemen User
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection