<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DukunganController;
use App\Http\Controllers\ExportLaporanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\StatusLaporanController;
use App\Http\Controllers\UlasanController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;

Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/peta', [PetaController::class, 'index'])->name('peta');
Route::get('/lacak', [LaporanController::class, 'track'])->name('laporan.track');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/daftar', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/email/verifikasi', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/email/verifikasi/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->route('dashboard')->with('status', 'Email berhasil diverifikasi.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verifikasi-kirim', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'verified', 'role:warga'])->group(function (): void {
    Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [LaporanController::class, 'store'])
        ->middleware('throttle:5,60')
        ->name('laporan.store');
    Route::post('/laporan/{laporan}/dukungan', [DukunganController::class, 'toggle'])
        ->middleware('throttle:20,1')
        ->name('laporan.dukungan');
    Route::post('/laporan/{laporan}/ulasan', [UlasanController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('laporan.ulasan');
});

Route::get('/laporan/{laporan:ticket_number}', [LaporanController::class, 'show'])->name('laporan.show');

Route::middleware(['auth', 'verified', 'role:warga,petugas,admin'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth', 'verified', 'role:petugas,admin'])
    ->group(function (): void {
        Route::get('/ekspor', [ExportLaporanController::class, 'csv'])->name('ekspor.csv');
        Route::get('/cetak', [ExportLaporanController::class, 'print'])->name('ekspor.cetak');
        Route::patch('/laporan/{laporan}/status', [StatusLaporanController::class, 'update'])
            ->name('laporan.status');
    });

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'role:admin'])
    ->group(function (): void {
        Route::get('/kelola', [AdminController::class, 'index'])->name('manage');
        Route::post('/instansi', [AdminController::class, 'storeInstansi'])->name('instansi.store');
        Route::patch('/instansi/{instansi}', [AdminController::class, 'updateInstansi'])->name('instansi.update');
        Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('kategori.store');
        Route::patch('/kategori/{kategori}/status', [AdminController::class, 'toggleKategori'])->name('kategori.toggle');
        Route::patch('/pengguna/{user}', [AdminController::class, 'updatePengguna'])->name('pengguna.update');
    });
