<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts/app');
});

// Route Siswa
Route::get('/siswa/daftar-wajah', [SiswaController::class, 'daftarWajah'])->name('siswa.daftar-wajah');
Route::post('/siswa/{id}/simpan-encoding', [SiswaController::class, 'simpanEncoding'])->name('siswa.simpan-encoding');
Route::get('/siswa/get-encodings', [SiswaController::class, 'getEncodings'])->name('siswa.get-encodings');
Route::resource('siswa', SiswaController::class);

// Route Absensi
Route::get('/absensi/kamera', [AbsensiController::class, 'kamera'])->name('absensi.kamera');
Route::post('/absensi/simpan-otomatis', [AbsensiController::class, 'simpanOtomatis'])->name('absensi.simpan-otomatis');
Route::resource('absensi', AbsensiController::class);

Route::resource('kelas', KelasController::class);

Route::get('/siswa/daftar-wajah', [SiswaController::class, 'daftarWajah'])->name('siswa.daftar-wajah');
Route::post('/siswa/{id}/simpan-encoding', [SiswaController::class, 'simpanEncoding'])->name('siswa.simpan-encoding');
