<?php

namespace App\Http\Controllers;

use App\Models\Bmn;

class OperatorController extends Controller
{
    public function dashboard()
    {
        $submissions = Bmn::where('created_by', auth()->id())
                         ->latest()
                         ->take(5)
                         ->get();
        
        return view('operator.dashboard', compact('submissions'));
    }

    public function history()
    {
        $submissions = Bmn::where('created_by', auth()->id())
                         ->latest()
                         ->paginate(10);
        
        return view('operator.history', compact('submissions'));
    }
}