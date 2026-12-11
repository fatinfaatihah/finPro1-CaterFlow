<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CashflowController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\RekeningPembayaranController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\UserController;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $menus = Menu::where('status', 'Tersedia')->take(4)->get();

    // Ambil data ulasan terbaru beserta data user-nya untuk ditampilkan di Landing Page
    $reviews = Review::with('user')->latest()->take(3)->get();

    return view('landingPage', compact('menus', 'reviews'));
})->name('landing');

Route::post('/chat', [ChatController::class, 'sendMessage'])->name('chat.send');

// Rute autentikasi bawaan (Login, Register, Logout)
Auth::routes();

// 1. Dashboard Khusus Admin
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/calender', [CalendarController::class, 'index'])->name('admin.calender');

    // Kelola Menu
    Route::get('/menu', [MenuController::class, 'tampil'])->name('admin.menu');
    Route::post('/menu/store', [MenuController::class, 'store'])->name('admin.menu.store');
    Route::put('/menu/update/{menu}', [MenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])->name('admin.menu.delete');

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

    // Ekspor data menu ke excel atau pdf
    Route::get('/menu/export-excel', [MenuController::class, 'exportExcel'])->name('admin.menu.excel');
    Route::get('/menu/export-pdf', [MenuController::class, 'exportPdf'])->name('admin.menu.pdf');

    // Kelola Rekening Pembayaran
    Route::get('/rekening', [RekeningPembayaranController::class, 'tampil'])->name('admin.rekening');
    Route::post('/rekening', [RekeningPembayaranController::class, 'simpan'])->name('admin.rekening.simpan');
    Route::put('/rekening/{rekening}', [RekeningPembayaranController::class, 'ubah'])->name('admin.rekening.ubah');
    Route::delete('/rekening/{rekening}', [RekeningPembayaranController::class, 'hapus'])->name('admin.rekening.hapus');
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

    // Ulasan & Rating
    Route::post('/orders/{order}/review', [ReviewController::class, 'store'])->name('user.orders.review');
});