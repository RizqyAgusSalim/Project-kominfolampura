<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::middleware(['auth:sanctum', 'role'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/developers', [PermintaanController::class, 'developers']);
    Route::get('/permintaan', [PermintaanController::class, 'index']);
    Route::post('/permintaan', [PermintaanController::class, 'store'])->middleware('role:operator');
    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show']);
    Route::post('/permintaan/{permintaan}/transisi', [PermintaanController::class, 'transisi']);
});
