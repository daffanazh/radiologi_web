<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkriningController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PASIEN
    Route::resource('pasien', PasienController::class);

    // SKRINING
    Route::get('/pasien/{pasien}/skrining', [SkriningController::class, 'create'])->name('skrining.create');
    Route::post('/pasien/{pasien}/skrining', [SkriningController::class, 'store'])->name('skrining.store');
    Route::get('/skrining/{skrining}/hitung-egfr', [SkriningController::class, 'egfr'])->name('skrining.hitung-egfr');
    Route::get('/skrining/{skrining}/hasil', [SkriningController::class, 'hasil'])->name('skrining.hasil');
    Route::post('/skrining/{skrining}/egfr', [SkriningController::class, 'storeEgfr'])->name('skrining.store-egfr');
    Route::get('/skrining/{skrining}/export-pdf', [SkriningController::class, 'exportPdf'])->name('skrining.export-pdf');
    Route::get('/skrining/{skrining}/rekomendasi', [SkriningController::class, 'rekomendasi'])->name('skrining.rekomendasi');
    Route::post('/skrining/{skrining}/konfirmasi-edukasi', [SkriningController::class, 'konfirmasiEdukasi'])->name('skrining.konfirmasi-edukasi');
});

require __DIR__.'/auth.php';
