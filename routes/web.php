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
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
