<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

//halaman utama 
Route::get('/', [AuthController::class, 'showLogin']);

//halaman login (GET)
Route::get('login', [AuthController::class, 'showLogin'])->name('login');

//memproses data login (POST)
Route::post('login', [AuthController::class, 'login'])->name('login.submit');

//menampilkan halaman dashboard (GET)
Route::get('dashboard', [AuthController::class, 'showDashboard'])->name('dashboard');