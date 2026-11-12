<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Landing Page utama
Route::get('/', function () {
    return view('landingPage');
})->name('landing');

// Rute autentikasi bawaan (Login, Register, Logout)
Auth::routes();

// 1. Dashboard Khusus Admin
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function(){
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/menu', [AdminController::class, 'menu'])->name('admin.menu');
    Route::get('/calender', [AdminController::class, 'calender'])->name('admin.calender');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/cashflow', [AdminController::class, 'cashflow'])->name('admin.cashflow');
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('admin.inquiries');
});

// 2. Dashboard Khusus User
Route::middleware(['auth', 'isUser'])->prefix('user')->group(function(){
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/orders', [UserController::class, 'orders'])->name('user.orders');
    Route::get('/checkout', [UserController::class, 'checkout'])->name('user.checkout');
});
