<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LampiranController;
use App\Http\Controllers\Web\PerangkatDaerahController;
use App\Http\Controllers\Web\PermintaanController;
use App\Http\Controllers\Web\TransisiController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');

    Route::middleware('role:operator')->group(function () {
        Route::get('/permintaan/create', [PermintaanController::class, 'create'])->name('permintaan.create');
        Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
    });

    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
    Route::get('/permintaan/{permintaan}/cetak', [PermintaanController::class, 'cetak'])->name('permintaan.cetak');
    Route::get('/permintaan/{permintaan}/edit', [PermintaanController::class, 'edit'])->name('permintaan.edit');
    Route::put('/permintaan/{permintaan}', [PermintaanController::class, 'update'])->name('permintaan.update');
    Route::delete('/permintaan/{permintaan}', [PermintaanController::class, 'destroy'])->name('permintaan.destroy');
    Route::post('/permintaan/{permintaan}/transisi', TransisiController::class)->name('permintaan.transisi');

    Route::get('/lampiran/{lampiran}/unduh', [LampiranController::class, 'download'])
        ->middleware('throttle:download')
        ->name('lampiran.unduh');

    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', UserController::class)->except(['show']);
        Route::resource('perangkat-daerah', PerangkatDaerahController::class)->except(['show']);
    });
});
