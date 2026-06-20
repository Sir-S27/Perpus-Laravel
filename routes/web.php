<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KebijakanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::patch('profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', KategoriController::class);
    Route::resource('buku', BukuController::class);
    Route::resource('kebijakan', KebijakanController::class);
    Route::resource('transaksi', TransaksiController::class);
    Route::post('transaksi/{transaksi}/kembali', [TransaksiController::class, 'kembali'])->name('transaksi.kembali');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::resource('anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota'
    ]);
});

require __DIR__ . '/auth.php';
