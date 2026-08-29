<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PelayananController;
use App\Http\Controllers\MakananMinumanController;
use App\Http\Controllers\PelayananPelangganController;
use App\Http\Controllers\KeluhanSaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama redirect ke login
Route::get('/', function () {
    return redirect('/login');
});

// ================== AUTENTIKASI ==================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register'); // khusus customer
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================== CUSTOMER ==================
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'customerDashboard'])->name('dashboard');

    // Pelayanan pelanggan
    Route::get('/pelayanan/form', [PelayananPelangganController::class, 'create'])->name('pelayanan.form');
    Route::post('/pelayanan', [PelayananPelangganController::class, 'store'])->name('pelayanan.store');
    Route::get('/pelayanan/riwayat', [PelayananPelangganController::class, 'riwayatUser'])->name('pelayanan.riwayat');

    // Keluhan/saran
    Route::get('/keluhan/form', [KeluhanSaranController::class, 'create'])->name('keluhan.form');
    Route::post('/keluhan', [KeluhanSaranController::class, 'store'])->name('keluhan.store');
    Route::get('/keluhan/riwayat', [KeluhanSaranController::class, 'riwayatUser'])->name('keluhan.riwayat');

    // Profil sendiri (customer TIDAK bisa lihat data user lain sama sekali)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ================== PETUGAS ==================
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'petugasDashboard'])->name('dashboard');
});

// ================== ADMIN ==================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

    // CRUD Barang, Pelayanan, Makanan/Minuman — khusus admin
    Route::resource('/barang', BarangController::class);
    Route::resource('/pelayanan', PelayananController::class);
    Route::resource('/makanan-minuman', MakananMinumanController::class);

    // Pengajuan pelayanan pelanggan (admin)
    Route::get('/pelayanan-pelanggan', [PelayananPelangganController::class, 'index'])->name('admin.pelayanan_pelanggan.index');
    Route::post('/pelayanan-pelanggan/{id}/status', [PelayananPelangganController::class, 'updateStatus'])->name('admin.pelayanan_pelanggan.updateStatus');
});

// ================== ADMIN + PETUGAS (kelola data user) ==================
// Diletakkan terpisah karena dua role ini boleh mengakses halaman yang sama,
// tapi hak CRUD di dalamnya dibatasi manual di UserController.
Route::middleware(['auth', 'role:admin,petugas'])->prefix('admin')->group(function () {
    Route::resource('/users', UserController::class);

    // Keluhan/saran boleh dilihat & direspon admin maupun petugas
    Route::get('/keluhan', [KeluhanSaranController::class, 'index'])->name('admin.keluhan.index');
    Route::post('/keluhan/{id}/respond', [KeluhanSaranController::class, 'respond'])->name('admin.keluhan.respond');
});
