<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Pasien\DashboardController as PasienDashboardController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Pasien\PendaftaranController;

Route::get('/', function () {
    return redirect('/welcome');
});

Route::get('/home', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect('/admin/dashboard')
            : redirect('/pasien/dashboard');
    }
    return redirect('/login');
})->name('home');
Auth::routes();

// Dashboard Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
        Route::resource('admin/dokter', DokterController::class);
        Route::resource('admin/jadwal', JadwalController::class);
        Route::resource('admin/pendaftaran', \App\Http\Controllers\Admin\PendaftaranController::class)
    ->names('admin.pendaftaran');
});

// Dashboard Pasien
Route::middleware(['auth', 'pasien'])->group(function () {
    Route::get('/pasien/dashboard', [PasienDashboardController::class, 'index'])
        ->name('pasien.dashboard');

    Route::get('/pasien/pendaftaran', [PendaftaranController::class, 'index'])
        ->name('pendaftaran.index');

    Route::post('/pasien/pendaftaran', [PendaftaranController::class, 'store'])
        ->name('pendaftaran.store');
        
        Route::get('/pasien/riwayat', [PendaftaranController::class, 'riwayat'])
    ->name('pendaftaran.riwayat');
});