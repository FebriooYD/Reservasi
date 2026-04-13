<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;
use PHPUnit\Metadata\Group;

Route::get('/', function () {
    return view('welcome');
});

// --- REGISTER ---
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);


// --- LOGIN ---
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

Route::middleware('auth')->group(function () {

    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');

});


Route::middleware(['auth'])->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index'); // Form
    Route::get('/reservasi/riwayat', [ReservasiController::class, 'show'])->name('reservasi.show'); // Tabel Riwayat
    Route::post('/register-reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
});


