<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/order/{token}', [OrderController::class, 'menu'])->name('customer.menu');
Route::post('/order/{token}/cart', [OrderController::class, 'add'])->name('customer.cart.add');
Route::get('/order/{token}/cart', [OrderController::class, 'cart'])->name('customer.cart');
Route::put('/order/{token}/cart', [OrderController::class, 'updateCart'])->name('customer.cart.update');
Route::post('/order/{token}/checkout', [OrderController::class, 'checkout'])->name('customer.checkout');
Route::get('/order/track/{orderCode}', [OrderController::class, 'track'])->name('order.track');

Route::get('/payment/{orderCode}', [PaymentController::class, 'show'])->name('payment.show');
Route::get('/payment/{orderCode}/refresh', [PaymentController::class, 'refresh'])->name('payment.refresh');
Route::post('/payment/orders/{order:order_code}/demo', [PaymentController::class, 'demo'])->name('payment.demo');
Route::post('/payment/notification', [PaymentController::class, 'notification'])->name('payment.notification');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/master/{resource}', [CatalogController::class, 'index'])->name('catalog.index');
        Route::post('/admin/master/{resource}', [CatalogController::class, 'store'])->name('catalog.store');
        Route::put('/admin/master/{resource}/{id}', [CatalogController::class, 'update'])->name('catalog.update');
        Route::delete('/admin/master/{resource}/{id}', [CatalogController::class, 'destroy'])->name('catalog.destroy');
        Route::get('/admin/restock', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::post('/admin/restock', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::put('/admin/restock/{purchase}', [PurchaseController::class, 'update'])->name('purchases.update');
        Route::delete('/admin/restock/{purchase}', [PurchaseController::class, 'destroy'])->name('purchases.destroy');
        Route::get('/admin/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/admin/reports/export', [ReportController::class, 'export'])->name('reports.export');
    });
    Route::middleware('role:kasir')->prefix('cashier')->name('cashier.')->group(function () {
        Route::get('/orders', [OrderController::class, 'cashierOrders'])->name('orders');
        Route::post('/orders/{order}/pay', [OrderController::class, 'confirmCash'])->name('confirm');
        Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('receipt');
        Route::get('/pos', [OrderController::class, 'pos'])->name('pos');
        Route::post('/pos', [OrderController::class, 'storePos'])->name('pos.store');
    });
    Route::middleware('role:dapur')->prefix('kitchen')->name('kitchen.')->group(function () {
        Route::get('/orders', [KitchenController::class, 'index'])->name('orders');
        Route::patch('/orders/{order}', [KitchenController::class, 'update'])->name('update');
    });
});
