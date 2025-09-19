<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

use App\Http\Controllers\IbuController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\KaderController;
use App\Http\Controllers\KunjunganController;

// Route::apiResource('ibu', IbuController::class);
// Route::apiResource('balita', BalitaController::class);
// Route::apiResource('kader', KaderController::class);
// Route::apiResource('kunjungan', KunjunganController::class);
// Route::get('kunjungan.create', [KunjunganController::class, 'create'])->name('kunjungan.create');