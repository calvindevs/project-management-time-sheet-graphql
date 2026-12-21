<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::view('/bagian', 'bagian.index')->name('bagian.index');
    Route::view('/level', 'level.index')->name('level.index');
    Route::view('/status', 'status.index')->name('status.index');
    Route::view('/mode-jam-kerja', 'mode-jam-kerja.index')->name('mode-jam-kerja.index');
    Route::view('/status-jam-kerja', 'status-jam-kerja.index')->name('status-jam-kerja.index');
    Route::view('/aktivitas', 'aktivitas.index')->name('aktivitas.index');
    Route::view('/proyek', 'proyek.index')->name('proyek.index');
    Route::view('/users-profile', 'users-profile.index')->name('users-profile.index');
    Route::view('/jenis-pesan', 'jenis-pesan.index')->name('jenis-pesan.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
