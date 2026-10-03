<?php

use App\Http\Controllers\Admin\PetaniController;
use App\Http\Controllers\KlasifikasiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:petani'])->group(function () {
    Route::get('/klasifikasi', [KlasifikasiController::class, 'create'])->name('klasifikasi.create');
    Route::post('/klasifikasi', [KlasifikasiController::class, 'store'])->name('klasifikasi.store');
    Route::get('/klasifikasi/{classificationHistory}', [KlasifikasiController::class, 'show'])->name('klasifikasi.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
    Route::get('/petani', [PetaniController::class, 'index'])->name('petani.index');
    Route::put('/petani/{petani}/password', [PetaniController::class, 'updatePassword'])->name('petani.password');
    Route::patch('/petani/{petani}/toggle-active', [PetaniController::class, 'toggleActive'])->name('petani.toggle-active');
});

require __DIR__.'/auth.php';
