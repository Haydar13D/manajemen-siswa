<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AuthController;

// LOGIN
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// REGISTER
Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// CRUD SISWA → Hanya Admin
Route::group([], function () {
    Route::resource('siswa', SiswaController::class);
})->middleware(['auth', 'role:admin']);

