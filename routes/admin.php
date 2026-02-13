<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Middleware\CheckAdminLoggedInOrNot;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
// Debug route (temporary)
Route::get('/admin/check-auth', function() {
    return [
        'is_logged_in' => auth()->guard('admin')->check(),
        'user' => auth()->guard('admin')->user(),
        'session' => session()->all()
    ];
})->name('admin.check-auth');


// Public routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/do-login', [AdminController::class, 'doLogin'])->name('admin.do-login');
});

// Protected routes
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    // Products
    Route::prefix('products')->controller(ProductController::class)->group(function () {
        Route::get('/', 'list')->name('admin.list');
        Route::get('/create', 'productCreate')->name('admin.products.create');
        Route::post('/store', 'productStore')->name('admin.products.store');
        Route::get('/delete/{id}', 'productDelete')->name('admin.products.delete');
        Route::get('/edit/{id}', 'productEdit')->name('admin.products.edit');
        Route::post('/update', 'productUpdate')->name('admin.products.update');
    });
});


});