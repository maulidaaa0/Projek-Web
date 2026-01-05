<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;

Route::get('/', function () {
    return redirect('/login');
});

// Login user (menyediakan link ke login admin)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/admin-login', [AuthController::class, 'showAdminLogin'])->name('admin-login');
Route::get('/admin/login', function () {
    return redirect('/admin-login');
});
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('filament.admin.auth.logout');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User dashboard
Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', [App\Http\Controllers\UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/create', [App\Http\Controllers\UserDashboardController::class, 'create'])->name('user.create');
    Route::post('/user/store', [App\Http\Controllers\UserDashboardController::class, 'store'])->name('user.store');
});

// Opsional: halaman tamu masih bisa diakses jika dibutuhkan
Route::get('/guest', [GuestController::class, 'index'])->name('guest.index');
