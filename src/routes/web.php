<?php

use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/sign-in', [LoginController::class, 'form'])->name('auth.login.form');
Route::post('/sign-in', [LoginController::class, 'login'])->name('auth.login.login');
Route::post('/sign-out', [LoginController::class, 'logout'])->name('auth.login.logout');

Route::get('/sign-up', [RegisterController::class, 'create'])->name('auth.register.create');
Route::post('/sign-up', [RegisterController::class, 'store'])->name('auth.register.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('app.dashboard')->middleware();
});
