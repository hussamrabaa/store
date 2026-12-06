<?php

use App\Http\Controllers\AccountOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/why-us', [PageController::class, 'whyUs'])->name('pages.why-us');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('pages.contact.submit');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

Route::get('/settings', [SettingsController::class, 'index'])->name('settings');

Route::middleware('auth')->group(function () {
    // Checkout requires a signed-in account so orders can be tracked to a user.
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // User account dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/orders', [AccountOrderController::class, 'index'])->name('dashboard.orders.index');
    Route::get('/dashboard/orders/{order}', [AccountOrderController::class, 'show'])->name('dashboard.orders.show');

    Route::middleware('role:admin,editor')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::post('products/{product}/retranslate', [AdminProductController::class, 'retranslate'])->name('products.retranslate');
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Admin-only dashboard
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('settings', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::patch('settings', [AdminSettingsController::class, 'update'])->name('settings.update');

        Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
        Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
