<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Gate;

class RegistrasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!Gate::allows('admin')) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('registrasi.index', [
            'users' => User::all()
        ]);
    }

    public function create()
    {
        if (!Gate::allows('admin')) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('registrasi.create');
    }

    public function store(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'unit_kerja' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:255'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'unit_kerja' => $request->unit_kerja,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
            'role' => 'user'
        ]);

        return redirect()->route('registrasi.index')
            ->with('success', 'User baru berhasil didaftarkan!');
    }
}