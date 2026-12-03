<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\Kitchen\KitchenOrderController;
use App\Http\Controllers\Admin\MenuController; 
use App\Http\Controllers\CashierController; 

// PINTU UTAMA: Langsung membuka halaman Menu Pelanggan saat mengakses localhost:8000
Route::get('/', [CustomerOrderController::class, 'index']);

// Jalur utama menu pemesanan (General QR Code)
Route::get('/order/menu', [CustomerOrderController::class, 'index']);

// Rute untuk memproses pesanan dari modal pop-up keranjang
Route::post('/order/process', [CustomerOrderController::class, 'processPayment']);

// Rute pelacakan status pesanan
Route::get('/order/track/{orderCode}', [CustomerOrderController::class, 'track']);
// Rute BARU untuk memproses pencarian dari Modal Riwayat
Route::post('/order/search-history', [CustomerOrderController::class, 'searchHistory']);

// Rute untuk menampilkan halaman QRIS
Route::get('/order/qris/{orderCode}', [CustomerOrderController::class, 'showQris'])->name('customer.qris');
// Rute untuk memproses simulasi bayar sukses
Route::post('/order/qris/{orderCode}/success', [CustomerOrderController::class, 'simulateQrisSuccess'])->name('customer.qris.success');
// Rute untuk melihat struk digital pelanggan
Route::get('/order/receipt/{orderCode}', [CustomerOrderController::class, 'receipt'])->name('customer.receipt');


// Route Kitchen / Dapur
Route::prefix('kitchen')->group(function () {
    Route::get('/dashboard', [KitchenOrderController::class, 'index']);
    Route::patch('/order/{id}/status', [KitchenOrderController::class, 'updateStatus'])->name('kitchen.updateStatus');
});

// Route Admin / Manajemen Menu
Route::prefix('admin')->group(function () {
    Route::get('/menus', [MenuController::class, 'index']);
    Route::get('/menus/create', [MenuController::class, 'create']);
    Route::post('/menus', [MenuController::class, 'store']);
    Route::get('/menus/{id}/edit', [MenuController::class, 'edit']); 
    Route::put('/menus/{id}', [MenuController::class, 'update'])->name('admin.menus.update'); 
    Route::delete('/menus/{id}', [MenuController::class, 'destroy'])->name('admin.menus.destroy');
});


// Route Kasir
Route::prefix('cashier')->group(function () {
    Route::get('/dashboard', [CashierController::class, 'index']);
    Route::patch('/order/{id}/pay', [CashierController::class, 'confirmPayment'])->name('cashier.confirmPayment');
    Route::get('/receipt/{orderCode}', [CashierController::class, 'receipt'])->name('cashier.receipt');
});