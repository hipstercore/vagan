<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController as AdminSaleController;
use App\Http\Controllers\Admin\StockByStoreController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\SaleController as SellerSaleController;
use App\Http\Controllers\Seller\StockController as SellerStockController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->hasRole('admin') ? 'admin.stock.index' : 'seller.stock.index');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('stores', StoreController::class)->except(['create', 'edit', 'show']);
    Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);
    Route::resource('users', UserController::class)->only(['index', 'store', 'destroy']);

    Route::get('stock', [AdminStockController::class, 'index'])->name('stock.index');
    Route::post('stock/incoming', [AdminStockController::class, 'incoming'])->name('stock.incoming');

    Route::get('stock-by-store', [StockByStoreController::class, 'index'])->name('stock-by-store.index');

    Route::get('sales', [AdminSaleController::class, 'index'])->name('sales.index');
    Route::post('sales', [AdminSaleController::class, 'store'])->name('sales.store');
});

Route::middleware(['auth', 'verified', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('stock', [SellerStockController::class, 'index'])->name('stock.index');

    Route::get('sales', [SellerSaleController::class, 'index'])->name('sales.index');
    Route::post('sales', [SellerSaleController::class, 'store'])->name('sales.store');
});

require __DIR__.'/auth.php';
