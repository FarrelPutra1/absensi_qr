<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LaporanController; // ✅ TAMBAHAN

// ================= ROOT =================
Route::get('/', function () {
    if (!session()->has('email')) {
        return redirect('/login');
    }

    if (session('role') == 'admin') {
        return redirect('/admin/dashboard');
    }

    return redirect('/siswa/dashboard');
});


// ================= AUTH =================
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);


// ================= DASHBOARD SISWA =================
Route::get('/siswa/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth.custom');


// ================= DASHBOARD ADMIN =================
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth.custom', 'admin']);


// ================= FIX /dashboard =================
Route::get('/dashboard', function () {
    if (!session()->has('email')) {
        return redirect('/login');
    }

    if (session('role') == 'admin') {
        return redirect('/admin/dashboard');
    }

    return redirect('/siswa/dashboard');
});


// ================= ABSENSI =================
Route::get('/scan', [AbsensiController::class, 'index'])
    ->middleware('auth.custom');

Route::post('/scan', [AbsensiController::class, 'scan'])
    ->middleware('auth.custom');

Route::get('/absensi/filter', [AbsensiController::class, 'filter'])
    ->middleware('auth.custom');

Route::get('/absensi/rekap', [AbsensiController::class, 'rekap'])
    ->middleware('auth.custom');


// ================= IZIN SISWA =================
Route::get('/siswa/izin', function () {
    return view('siswa.izin');
})->middleware('auth.custom');

Route::post('/siswa/izin', [AbsensiController::class, 'izin'])
    ->middleware('auth.custom');


// ================= IZIN ADMIN =================
Route::get('/admin/izin', [AbsensiController::class, 'listIzin'])
    ->middleware(['auth.custom', 'admin']);


// ================= QR SISWA =================
Route::get('/qr-siswa', [QrController::class, 'index'])
    ->middleware('auth.custom');

Route::get('/download-qr/{nis}', [QrController::class, 'download'])
    ->middleware('auth.custom');

Route::get('/tambah-siswa', [QrController::class, 'create'])
    ->middleware('admin');

Route::post('/tambah-siswa', [QrController::class, 'store'])
    ->middleware('admin');

Route::get('/siswa/create', [SiswaController::class, 'create']);
Route::post('/siswa/store', [SiswaController::class, 'store']);


// ================= REDIRECT TAMBAHAN =================
Route::get('/home', function () {
    return redirect('/dashboard');
});

Route::get('/cek', function () {
    return redirect('/dashboard');
});


// ================= LAPORAN ADMIN =================
Route::get('/admin/laporan', [LaporanController::class, 'index'])
    ->middleware(['auth.custom', 'admin']);
    Route::get('/admin/laporan/export', [LaporanController::class, 'export'])
    ->middleware(['auth.custom', 'admin']);

    // ================= PROFILE SISWA =================
    Route::get('/profile', [SiswaController::class, 'profile'])
    ->middleware('auth.custom');

Route::get('/qr-saya', [SiswaController::class, 'qrSaya'])
    ->middleware('auth.custom');

Route::post('/profile/upload-foto', [SiswaController::class, 'uploadFoto'])
    ->middleware('auth.custom')
    ->name('profile.upload');