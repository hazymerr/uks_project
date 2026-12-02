<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest routes (Login only — public registration disabled)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Authenticated routes (Single role: Petugas UKS dengan akses penuh CRUD)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/akun/password', [AuthController::class, 'showChangePassword'])->name('account.password.edit');
    Route::put('/akun/password', [AuthController::class, 'updatePassword'])->name('account.password.update');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', fn () => redirect()->route('dashboard'));

    // Export PDF & Excel
    Route::get('/siswas/export/pdf', [SiswaController::class, 'exportPdf'])->name('siswas.export.pdf');
    Route::get('/siswas/export/excel', [SiswaController::class, 'exportExcel'])->name('siswas.export.excel');
    Route::get('/obats/export/pdf', [ObatController::class, 'exportPdf'])->name('obats.export.pdf');
    Route::get('/obats/export/excel', [ObatController::class, 'exportExcel'])->name('obats.export.excel');
    Route::get('/kunjungans/export/pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungans.export.pdf');
    Route::get('/kunjungans/export/excel', [KunjunganController::class, 'exportExcel'])->name('kunjungans.export.excel');

    // CRUD Data Utama & Akun Petugas UKS
    Route::resource('siswas', SiswaController::class);
    Route::resource('obats', ObatController::class);
    Route::resource('kunjungans', KunjunganController::class);
    Route::resource('users', UserController::class);
});
