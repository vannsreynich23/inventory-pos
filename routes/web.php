<?php

use App\Http\Controllers\{AuthController, CategoryController, OrderController, PosController, ProductController, StockController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Guests only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Logged-in users (admin and staff)
Route::middleware('auth')->group(function () {
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/', '/pos');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    Route::get('/stock-in', [StockController::class, 'create'])->name('stock.create');
    Route::post('/stock-in', [StockController::class, 'store'])->name('stock.store');
    Route::get('/movements', [StockController::class, 'history'])->name('stock.history');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/export', [OrderController::class, 'export'])->name('orders.export');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Admin only
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('products', ProductController::class)->except(['index', 'show']);
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
        Route::delete('/settings', [\App\Http\Controllers\SettingsController::class, 'reset'])->name('settings.reset');
        Route::get('/reports/export', [\App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');
        Route::resource('users', \App\Http\Controllers\UserController::class)->only(['index', 'store', 'update', 'destroy']);

        });
});
