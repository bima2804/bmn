<?php

namespace App\Http\Controllers;

use App\Models\Bmn;
use App\Models\Pemakaian;
use App\Models\Distribusi;
use App\Models\Pengembalian;
use App\Models\Penghapusan;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalItems' => Bmn::count(),
            'totalPemakaian' => Pemakaian::count(),
            'totalDistribusi' => Distribusi::count(),
            'totalPengembalian' => Pengembalian::count(),
            'totalPenghapusan' => Penghapusan::count()
        ];

        return view('dashboard.index', $data);
    }
}