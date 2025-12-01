<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;

// Customer Routes
Route::get('/', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/menu/{id}', [CustomerController::class, 'show'])->name('customer.menu.show');
Route::post('/cart/add', [CustomerController::class, 'addToCart'])->name('customer.cart.add');
Route::post('/cart/update', [CustomerController::class, 'updateCart'])->name('customer.cart.update');
Route::get('/cart', [CustomerController::class, 'cart'])->name('customer.cart');
Route::get('/cart/info', [CustomerController::class, 'getCartInfo'])->name('customer.cart.info');
Route::post('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
Route::get('/status', [CustomerController::class, 'status'])->name('customer.status');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
    
    // Order Management Routes
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::delete('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.destroy');
    Route::post('/orders/bulk-action', [\App\Http\Controllers\Admin\OrderController::class, 'bulkAction'])->name('orders.bulk-action');
    
    // Inventory Management Routes
    Route::get('/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/{id}/update-stock', [\App\Http\Controllers\Admin\InventoryController::class, 'updateStock'])->name('inventory.update-stock');
    Route::post('/inventory/bulk-update', [\App\Http\Controllers\Admin\InventoryController::class, 'bulkUpdateStock'])->name('inventory.bulk-update');
    Route::get('/inventory/restock-alert', [\App\Http\Controllers\Admin\InventoryController::class, 'restockAlert'])->name('inventory.restock-alert');
    
    // User Management Routes
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{name}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::get('/users/analytics', [\App\Http\Controllers\Admin\UserController::class, 'analytics'])->name('users.analytics');
    
    // Settings Routes
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/umkm', [\App\Http\Controllers\Admin\SettingsController::class, 'updateUmkm'])->name('settings.update-umkm');
    Route::post('/settings/app', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSettings'])->name('settings.update-app');
    Route::post('/settings/reset', [\App\Http\Controllers\Admin\SettingsController::class, 'resetSettings'])->name('settings.reset');
    Route::post('/settings/export', [\App\Http\Controllers\Admin\SettingsController::class, 'exportData'])->name('settings.export');
    Route::post('/settings/clear-cache', [\App\Http\Controllers\Admin\SettingsController::class, 'clearCache'])->name('settings.clear-cache');
});

// Dummy Logout Route
Route::post('/logout', function () {
    return redirect('/');
})->name('logout');
