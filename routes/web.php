<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CashController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\User\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\CashflowController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\User\OrderController as UserOrderController;

Route::get('/', function () {
    $menus = \App\Models\Menu::where('status', 'Tersedia')->take(4)->get();
    return view('landingPage', compact('menus'));
})->name('landing');

// Rute autentikasi bawaan (Login, Register, Logout)
Auth::routes();

// 1. Dashboard Khusus Admin
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/calender', [AdminController::class, 'calender'])->name('admin.calender');

    // Kelola Menu
    Route::get('/menu', [MenuController::class, 'tampil'])->name('admin.menu');
    Route::post('/menu/store', [MenuController::class, 'store'])->name('admin.menu.store');
    Route::put('/menu/update/{menu}', [MenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/menu/delete/{menu}', [MenuController::class, 'destroy'])->name('admin.menu.destroy');

    // Pencatatan Kas
    Route::get('/cashflow', [CashflowController::class, 'index'])->name('admin.cashflow');
    Route::post('/cashflow/store', [CashflowController::class, 'store'])->name('admin.cashflow.store');
    Route::delete('/cashflow/delete/{cashflow}', [CashflowController::class, 'destroy'])->name('admin.cashflow.destroy');

    // Daftar Pesanan
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::put('/orders/update/{order}', [OrderController::class, 'update'])->name('admin.orders.update');

    // Pertanyaan Masuk
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('admin.inquiries');
    Route::post('/inquiries/{inquiry}/reply', [InquiryController::class, 'reply'])->name('admin.inquiries.reply');
});

// 2. Dashboard Khusus User
Route::middleware(['auth', 'isUser'])->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/checkout', [UserController::class, 'checkout'])->name('user.checkout');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Riwayat & Buat Pesanan User
    Route::get('/orders', [UserOrderController::class, 'index'])->name('user.orders');
    Route::post('/orders/store', [UserOrderController::class, 'store'])->name('user.orders.store');
    Route::post('/orders/{order}/inquire', [InquiryController::class, 'store'])->name('user.orders.inquire');
});

