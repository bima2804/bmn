@extends('layouts.error')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-danger text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="fas fa-ban mr-2"></i>Akses Ditolak
                        </h3>
                        <span class="badge badge-light">Error 403</span>
                    </div>
                </div>
                
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <img src="{{ asset('img/403-error.svg') }}" alt="403 Forbidden" class="img-fluid" style="max-height: 200px;">
                    </div>
                    
                    <h2 class="text-danger mb-3">Maaf, Anda Tidak Memiliki Akses!</h2>
                    
                    <p class="lead text-gray-700 mb-4">
                        Anda tidak memiliki izin untuk mengakses halaman ini. 
                        Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.
                    </p>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Kembali
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt mr-2"></i>Ke Dashboard
                        </a>
                        @auth
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('registrasi.index') }}" class="btn btn-info">
                                <i class="fas fa-user-shield mr-2"></i>Kelola Akses
                            </a>
                            @endif
                        @endauth
                    </div>
                </div>
                
                <div class="card-footer bg-light text-center">
                    <small class="text-muted">
                        Sistem Manajemen BMN &copy; {{ date('Y') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection