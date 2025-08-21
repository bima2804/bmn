<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;

class RegistrasiController extends Controller
{
    /**
     * Display a listing of registered users.
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('auth.registrasi.index', [
            'users' => $users,
            'title' => 'Daftar Pengguna'
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('auth.registrasi.create', [
            'title' => 'Tambah Pengguna Baru'
        ]);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,operator,user'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('registrasi.index')
            ->with('success', 'User berhasil didaftarkan');
    }
}