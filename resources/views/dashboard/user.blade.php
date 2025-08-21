<div class="col-xl-12">
    <!-- Welcome Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Selamat Datang, {{ auth()->user()->name }}</h6>
        </div>
        <div class="card-body text-center">
            <img src="{{ asset('img/user-dashboard.svg') }}" alt="User Dashboard" class="img-fluid mb-4" style="max-height: 200px;">
            <h4 class="text-gray-800 mb-3">Sistem Manajemen BMN</h4>
            <p class="mb-4">Anda dapat melaporkan pemakaian dan pengembalian BMN melalui sistem ini</p>
        </div>
    </div>

    <!-- My Borrowed Items -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">BMN yang Saya Pinjam</h6>
        </div>
        <div class="card-body">
            @if($myBorrowedItems->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-gray-100">
                        <tr>
                            <th>Nama BMN</th>
                            <th>Kode</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myBorrowedItems as $item)
                        <tr>
                            <td>{{ $item->bmn->nama }}</td>
                            <td>{{ $item->bmn->kode }}</td>
                            <td>{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $item->status === 'aktif' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pengembalian.create', $item->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-undo"></i> Kembalikan
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-box-open fa-3x text-gray-300 mb-3"></i>
                <p class="text-gray-600">Anda tidak memiliki BMN yang sedang dipinjam</p>
                <a href="{{ route('pemakaian.create') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-plus"></i> Ajukan Peminjaman
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <a href="{{ route('pemakaian.create') }}" class="btn btn-primary btn-block py-3">
                <i class="fas fa-hand-holding mr-2"></i> Ajukan Peminjaman
            </a>
        </div>
        <div class="col-md-6 mb-4">
            <a href="{{ route('pengembalian.index') }}" class="btn btn-success btn-block py-3">
                <i class="fas fa-undo mr-2"></i> Lihat Pengembalian
            </a>
        </div>
    </div>
</div>