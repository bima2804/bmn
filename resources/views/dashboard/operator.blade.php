<div class="col-xl-12">
    <!-- Card Header -->
     <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayDistributions ?? 0 }}</div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Operator Dashboard</h6>
        </div>
        <div class="card-body">
            <!-- Quick Stats Row -->
            <div class="row">
                <!-- BMN Tersedia -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        BMN Tersedia</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $availableBmn }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BMN Dipinjam -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        BMN Dipinjam</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $borrowedBmn }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Distribusi Hari Ini -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Distribusi Hari Ini</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayDistributions }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-truck fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Tasks -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">Tugas Tertunda</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($pendingTasks as $task)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $task->description }}
                            <span class="badge badge-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'primary') }} badge-pill">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <a href="{{ route('pengadaan.create') }}" class="btn btn-primary btn-block py-3">
                        <i class="fas fa-cart-plus mr-2"></i> Buat Pengadaan
                    </a>
                </div>
                <div class="col-md-4 mb-4">
                    <a href="{{ route('distribusi.create') }}" class="btn btn-success btn-block py-3">
                        <i class="fas fa-truck mr-2"></i> Buat Distribusi
                    </a>
                </div>
                <div class="col-md-4 mb-4">
                    <a href="{{ route('operator.riwayat') }}" class="btn btn-info btn-block py-3">
                        <i class="fas fa-history mr-2"></i> Lihat Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>