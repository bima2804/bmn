<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BmnController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\PemakaianController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PenghapusanController;
use App\Http\Controllers\RegistrasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__.'/auth.php';

// Redirect root based on auth status
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

Route::prefix('profile')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // BMN Management Routes
    Route::prefix('bmn')->group(function() {
        Route::get('/', [BmnController::class, 'index'])->name('bmn.index');
        Route::get('/create', [BmnController::class, 'create'])->name('bmn.create');
        Route::post('/', [BmnController::class, 'store'])->name('bmn.store');
        Route::get('/{bmn}/edit', [BmnController::class, 'edit'])->name('bmn.edit');
        Route::put('/{bmn}', [BmnController::class, 'update'])->name('bmn.update');
        Route::delete('/{bmn}', [BmnController::class, 'destroy'])->name('bmn.destroy');
        Route::get('/export', [BmnController::class, 'export'])->name('bmn.export');
        Route::post('/import', [BmnController::class, 'import'])->name('bmn.import');
        Route::get('/download-template', [BmnController::class, 'downloadTemplate'])->name('bmn.downloadTemplate');
    });

    // Registration Routes (Admin Only)
    Route::middleware(['can:admin'])->group(function () {
        Route::prefix('registrasi')->group(function () {
            Route::get('/', [RegistrasiController::class, 'index'])->name('registrasi.index');
            Route::get('/create', [RegistrasiController::class, 'create'])->name('registrasi.create');
            Route::post('/', [RegistrasiController::class, 'store'])->name('registrasi.store');
        });
    });

    // Profile Management
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // Admin Only Routes
    Route::middleware(['can:admin'])->group(function () {
        // User Management
        Route::resource('users', UserController::class)->except(['show']);
    });
    
    // Penghapusan - Dibuka untuk semua yang login
    Route::resource('penghapusan', PenghapusanController::class);
    
    // Pegawai Management Routes
    Route::resource('pegawai', PegawaiController::class);
    Route::get('/pegawai/export', [PegawaiController::class, 'export'])->name('pegawai.export');
    Route::post('/pegawai/import', [PegawaiController::class, 'import'])->name('pegawai.import');
    
    // Procurement
    Route::resource('pengadaan', PengadaanController::class);
    
    // Distribution
    Route::resource('distribusi', DistribusiController::class);
    
    // Usage
    Route::resource('pemakaian', PemakaianController::class);
    
    // Return
    Route::resource('pengembalian', PengembalianController::class);

    // Master BMN Menu Routes
    Route::prefix('master-bmn')->group(function () {
        Route::get('/pengadaan', function () {
            return view('master.pengadaan');
        })->name('pengadaan');
        
        Route::get('/distribusi', function () {
            return view('master.distribusi');
        })->name('distribusi');
        
        Route::get('/pemakaian', function () {
            return view('master.pemakaian');
        })->name('pemakaian');
        
        Route::get('/pengembalian', function () {
            return view('master.pengembalian');
        })->name('pengembalian');
    });
});

// Fallback Route
Route::fallback(function () {
    return redirect(auth()->check() ? '/dashboard' : '/login');
});