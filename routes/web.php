<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.exportPdf');
    Route::get('kunjungan/export-excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.exportExcel');

    Route::get('kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create');
    Route::post('kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');

    Route::get('siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('obat', [ObatController::class, 'index'])->name('obat.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('siswa', SiswaController::class)->except(['index', 'show']);
        Route::resource('obat', ObatController::class)->except(['index', 'show']);
        Route::resource('kunjungan', KunjunganController::class)->only(['edit', 'update', 'destroy']);
    });
});
