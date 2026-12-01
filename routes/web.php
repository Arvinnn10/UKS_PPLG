<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('kunjungan.index');
});

Route::get('kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.exportPdf');
Route::get('kunjungan/export-excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.exportExcel');

Route::resource('siswa', SiswaController::class)->except(['show']);
Route::resource('obat', ObatController::class)->except(['show']);
Route::resource('kunjungan', KunjunganController::class)->except(['show']);
