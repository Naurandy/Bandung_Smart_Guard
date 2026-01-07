<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\LaporanRTController;

// LOGIN
Route::post('/login', [AuthController::class, 'login']);

// REGISTER PER ROLE
Route::post('/register/warga', [AuthController::class, 'registerWarga']);
Route::post('/register/rt', [AuthController::class, 'registerRT']);
Route::post('/register/pihak-berwajib', [AuthController::class, 'registerPihakBerwajib']);
Route::post('/register/petugas-keamanan', [AuthController::class, 'registerPetugasKeamanan']);

// PROFILE (SANCTUM)
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/profile/password', [AuthController::class, 'changePassword']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::post('/laporan', [LaporanController::class, 'store']); // warga
    Route::post('/laporan/{id}/forward', [LaporanController::class, 'forward']); // rt/petugas/pihak berwajib
    Route::delete('/laporan/{id}', [LaporanController::class, 'destroy']);

    
Route::get('/laporan/rt/inbox', [LaporanRTController::class, 'inbox']);
Route::get('/laporan/rt', [LaporanRTController::class, 'index']);
Route::post('/laporan/{laporanId}/rt', [LaporanRTController::class, 'store']);
Route::delete('/laporan/rt/{id}', [LaporanRTController::class, 'destroy']);
Route::middleware('auth:sanctum')->post('/laporan/rt/create', [LaporanRTController::class, 'storeRtBaru']);
Route::middleware('auth:sanctum')->get('/laporan/warga/riwayat', [\App\Http\Controllers\Api\LaporanController::class, 'riwayatWarga']);



});

