<?php

use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HasilKlasifikasiController;
use App\Http\Controllers\Admin\PetaniController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KlasifikasiController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// Pintu masuk umum: arahkan ke halaman utama sesuai role
Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('klasifikasi.create');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Detail artikel boleh dibuka admin maupun petani
    Route::get('/artikel/{article}', [ArtikelController::class, 'show'])->name('artikel.show');
});

Route::middleware(['auth', 'role:petani'])->group(function () {
    Route::get('/klasifikasi', [KlasifikasiController::class, 'create'])->name('klasifikasi.create');
    Route::post('/klasifikasi', [KlasifikasiController::class, 'store'])->name('klasifikasi.store');
    Route::get('/klasifikasi/{classificationHistory}', [KlasifikasiController::class, 'show'])->name('klasifikasi.show');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::delete('/riwayat/{classificationHistory}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');

    Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');

    Route::get('/akun', [AkunController::class, 'show'])->name('akun.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/hasil-klasifikasi', [HasilKlasifikasiController::class, 'index'])->name('hasil.index');

    Route::get('/petani', [PetaniController::class, 'index'])->name('petani.index');
    Route::get('/petani/create', [PetaniController::class, 'create'])->name('petani.create');
    Route::post('/petani', [PetaniController::class, 'store'])->name('petani.store');
    Route::put('/petani/{petani}/password', [PetaniController::class, 'updatePassword'])->name('petani.password');
    Route::patch('/petani/{petani}/toggle-active', [PetaniController::class, 'toggleActive'])->name('petani.toggle-active');

    Route::resource('artikel', AdminArtikelController::class)
        ->parameters(['artikel' => 'article'])
        ->except('show');
});

require __DIR__.'/auth.php';
