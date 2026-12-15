
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\BadgePesertaController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\RegistrasiController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

// CRUD Peserta
Route::resource('peserta', PesertaController::class);

// CRUD Badge Peserta
Route::resource('badge', BadgePesertaController::class);

// CRUD Workshop
Route::resource('workshop', WorkshopController::class);

// CRUD Registrasi
Route::resource('registrasi', RegistrasiController::class);

