<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;



Route::get('/', function () {
    return view('landing');
});

// Route login
Route::get('/login', [AuthController::class, 'login'])->name('login');

// Route Dashboard
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

// Route User
Route::get('/user', [UserController::class, 'user'])->name('user');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{$id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/{$id}', [UserController::class, 'update'])->name('user.update');
Route::delete('user/{$id}', [UserController::class, 'destroy'])->name('user.destroy');

// Route Penjualan0

// Route Barang