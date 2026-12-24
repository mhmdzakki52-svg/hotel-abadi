<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('beranda');

Route::get('/pesan/{tipe}', [ReservasiController::class, 'create'])->name('reservasi.create');
Route::post('/pesan/{tipe}', [ReservasiController::class, 'store'])->name('reservasi.store');
Route::get('/bukti/{reservasi:kode_booking}', [ReservasiController::class, 'show'])->name('reservasi.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::patch('/admin/reservasi/{reservasi}', [AdminController::class, 'update'])->name('admin.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});