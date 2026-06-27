<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');


// BUYER
Route::middleware(['auth', 'role:buyer'])
    ->group(function () {
        Route::get('/dashboard', function () {
            return Inertia::render('Buyer/Dashboard');
        })->name('dashboard');

        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout.index');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        Route::resource('orders', OrderController::class)
            ->only(['index', 'show']);

        Route::get('/orders/{order}/payment', [PaymentController::class, 'show'])
            ->name('orders.payment');

        Route::post('/orders/{order}/payment', [PaymentController::class, 'upload'])
            ->name('orders.payment.upload');
    });


// SELLER
Route::middleware(['auth', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return Inertia::render('Seller/Dashboard');
        })->name('dashboard');

        Route::resource('products', SellerProductController::class);

        Route::resource('orders', SellerOrderController::class)
            ->only(['index', 'show']);

        Route::post('/orders/{order}/verify', [SellerOrderController::class, 'verify'])
            ->name('orders.verify');

        Route::post('/orders/{order}/reject', [SellerOrderController::class, 'reject'])
            ->name('orders.reject');

        Route::post('/orders/{order}/ship', [SellerOrderController::class, 'ship'])
            ->name('orders.ship');
    });


// ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return Inertia::render('Admin/Dashboard');
        })->name('dashboard');

        Route::resource('categories', CategoryController::class)
            ->except(['show']);
    });


// SEMUA USER LOGIN
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return Inertia::render('Profile/Edit');
    })->name('profile.edit');
});

require __DIR__ . '/auth.php';