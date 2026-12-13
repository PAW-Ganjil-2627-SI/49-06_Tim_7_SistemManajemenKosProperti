<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TipeKamarController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman umum
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('kamar.index'));

// Fitur A (Basmal) - Master Kamar, bisa dilihat tanpa login
Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');
Route::get('/kamar/detail', [KamarController::class, 'detail'])->name('kamar.detail');

// Halaman pesan kamar: tamu akan melihat ajakan login
Route::get('/pesan', [PesananController::class, 'create'])->name('pesan.create');

/*
|--------------------------------------------------------------------------
| Autentikasi (satu sistem login untuk semua fitur)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dipakai oleh komponen bawaan Breeze: arahkan sesuai role
    Route::get('/dashboard', function () {
        return in_array(Auth::user()->role, ['admin', 'petugas'], true)
            ? redirect()->route('admin.kamar.index')
            : redirect()->route('pesan.create');
    })->name('dashboard');

    // Pemesanan kamar (semua user yang login)
    Route::post('/pesan', [PesananController::class, 'store'])->name('pesan.store');
    Route::get('/pesanan-saya', [PesananController::class, 'index'])->name('pesanan-saya.index');
    Route::get('/pesanan-saya/{id}/edit', [PesananController::class, 'edit'])->whereNumber('id')->name('pesanan-saya.edit');
    Route::put('/pesanan-saya/{id}', [PesananController::class, 'update'])->whereNumber('id')->name('pesanan-saya.update');
    Route::delete('/pesanan-saya/{id}', [PesananController::class, 'destroy'])->whereNumber('id')->name('pesanan-saya.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin & Petugas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    // Fitur A (Basmal) - Kelola tipe kamar
    Route::get('/admin/kamar', [TipeKamarController::class, 'index'])->name('admin.kamar.index');
    Route::get('/admin/kamar/create', [TipeKamarController::class, 'create'])->name('admin.kamar.create');
    Route::post('/admin/kamar', [TipeKamarController::class, 'store'])->name('admin.kamar.store');
    Route::get('/admin/kamar/{tipeKamar}/edit', [TipeKamarController::class, 'edit'])->name('admin.kamar.edit');
    Route::put('/admin/kamar/{tipeKamar}', [TipeKamarController::class, 'update'])->name('admin.kamar.update');

    // Fitur B (Fiorello) - Data penghuni
    Route::get('/penghuni', [PenghuniController::class, 'index'])->name('penghuni.index');
    Route::get('/penghuni/create', [PenghuniController::class, 'create'])->name('penghuni.create');
    Route::post('/penghuni', [PenghuniController::class, 'store'])->name('penghuni.store');
    Route::get('/penghuni/{penghuni}/edit', [PenghuniController::class, 'edit'])->name('penghuni.edit');
    Route::put('/penghuni/{penghuni}', [PenghuniController::class, 'update'])->name('penghuni.update');

    // Fitur C (Nazwa) - Data staff
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
});

// Hapus data: khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/kamar/{tipeKamar}/hapus', [TipeKamarController::class, 'konfirmasiHapus'])->name('admin.kamar.confirm-delete');
    Route::delete('/admin/kamar/{tipeKamar}', [TipeKamarController::class, 'destroy'])->name('admin.kamar.destroy');
    Route::delete('/penghuni/{penghuni}', [PenghuniController::class, 'destroy'])->name('penghuni.destroy');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');
});

Route::get('/api/cek-data', function () {
    return \App\Models\Penghuni::all();
});