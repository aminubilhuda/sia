<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Parent\AbsensiController;
use App\Http\Controllers\Parent\DashboardController;
use App\Http\Controllers\Parent\NilaiController;
use App\Http\Controllers\Parent\NotifikasiController;
use App\Http\Controllers\Parent\ProfilController;
use App\Http\Controllers\Parent\RaporController;
use App\Http\Controllers\Parent\SppController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role.parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('absensi', [AbsensiController::class, 'index'])->name('absensi');
    Route::get('nilai', [NilaiController::class, 'index'])->name('nilai');
    Route::get('rapor', [RaporController::class, 'index'])->name('rapor');
    Route::get('rapor/{rapor}/download', [RaporController::class, 'download'])->name('rapor.download');
    Route::get('spp', [SppController::class, 'index'])->name('spp');
    Route::post('spp/{tagihan}/upload', [SppController::class, 'upload'])->name('spp.upload');
    Route::get('profil', [ProfilController::class, 'index'])->name('profil');

    Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::post('notifikasi/{id}/read', [NotifikasiController::class, 'markRead'])->name('notifikasi.read');
    Route::get('notifikasi/unread-count', [NotifikasiController::class, 'unreadCount'])->name('notifikasi.unread');
});
