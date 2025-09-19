<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IbuController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\KaderController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


Route::apiResource('ibu', IbuController::class);
Route::apiResource('balita', BalitaController::class);
Route::apiResource('kader', KaderController::class);
Route::apiResource('kunjungan', KunjunganController::class);

Route::get('balita.create', [BalitaController::class, 'create'])->name('balita.create');
Route::get('/balita/edit/{id}', [BalitaController::class, 'edit'])->name('balita.edit');
Route::get('kunjungan.create', [KunjunganController::class, 'create'])->name('kunjungan.create');
Route::get('/kunjungan/edit/{id}', [KunjunganController::class, 'edit'])->name('kunjungan.edit');
Route::get('/ibu/edit/{id}', [IbuController::class, 'edit'])->name('ibu.edit');