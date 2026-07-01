<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\GuruDataController;
use App\Http\Controllers\Admin\GuruAccountController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\PasswordRequestController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\Admin\SemuaLaporanController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\RiwayatController;
use App\Http\Controllers\Guru\PasswordChangeController;
use App\Http\Controllers\Kepsek\DashboardController as KepsekDashboardController;
use App\Http\Controllers\Kepsek\LaporanController as KepsekLaporanController;
use App\Http\Controllers\Kepsek\KedisiplinanController;

// ===== AUTH =====
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== REDIRECT =====
Route::get('/', function () {
    return redirect('/login');
});

// ===== DASHBOARD REDIRECT =====
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) return redirect()->route('admin.dashboard');
    if ($user->isGuru()) return redirect()->route('guru.dashboard');
    if ($user->isKepsek()) return redirect()->route('kepsek.dashboard');
    return redirect('/login');
})->middleware('auth');

// ===== ADMIN =====
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::resource('guru-data', GuruDataController::class)->except(['show']);
    Route::resource('guru-accounts', GuruAccountController::class)->except(['show']);
    Route::resource('absensi', AbsensiController::class)->except(['show']);

    Route::get('password-requests', [PasswordRequestController::class, 'index'])->name('password-requests.index');
    Route::post('password-requests/{id}/approve', [PasswordRequestController::class, 'approve'])->name('password-requests.approve');
    Route::post('password-requests/{id}/reject', [PasswordRequestController::class, 'reject'])->name('password-requests.reject');

    // Rekap Bulanan + Cetak PDF + Simpan Laporan + Reset Laporan
    Route::get('rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('rekap/cetak-pdf', [RekapController::class, 'cetakPdf'])->name('rekap.cetak-pdf');
    Route::post('rekap/simpan-laporan', [RekapController::class, 'simpanLaporan'])->name('rekap.simpan-laporan');
    Route::get('semua-laporan', [SemuaLaporanController::class, 'index'])->name('semua-laporan.index');
});

// ===== GURU =====
Route::middleware(['auth'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

    Route::get('/absen', [GuruAbsensiController::class, 'create'])->name('absen.create');
    Route::post('/absen', [GuruAbsensiController::class, 'store'])->name('absen.store');
    Route::put('/absen/{id}/keluar', [GuruAbsensiController::class, 'updateKeluar'])->name('absen.keluar');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

    Route::get('/password-change', [PasswordChangeController::class, 'create'])->name('password-change.create');
    Route::post('/password-change', [PasswordChangeController::class, 'store'])->name('password-change.store');
});

// ===== KEPSEK =====
Route::middleware(['auth'])->prefix('kepsek')->name('kepsek.')->group(function () {
    Route::get('/dashboard', [KepsekDashboardController::class, 'index'])->name('dashboard');

    // Laporan
    Route::get('/laporan', [KepsekLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{id}', [KepsekLaporanController::class, 'show'])->name('laporan.detail');
    Route::get('/laporan/{id}/cetak-pdf', [KepsekLaporanController::class, 'cetakPdf'])->name('laporan.cetak-pdf');

    // Kedisiplinan
    Route::get('/kedisiplinan', [KedisiplinanController::class, 'index'])->name('kedisiplinan.index');
    Route::get('/kedisiplinan/cetak-pdf', [KedisiplinanController::class, 'cetakPdf'])->name('kedisiplinan.cetak-pdf');
    Route::get('/kedisiplinan/guru/{id}', [KedisiplinanController::class, 'detail'])->name('kedisiplinan.detail');
});