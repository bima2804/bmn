@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Dashboard Operator</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('operator.bmn.create') }}" class="btn btn-primary mb-3">
                + Ajukan BMN Baru
            </a>

            <h5>Pengajuan Terakhir</h5>
            <table class="table">
                @foreach($submissions as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>
                        <span class="badge bg-{{ $item->status === 'approved' ? 'success' : 'warning' }}">
                            {{ $item->status }}
                        </span>
                    </td>a
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
@endsection