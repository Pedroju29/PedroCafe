<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;  
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

// Home page = menu page
Route::get('/', [MenuController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/item/{item}', [MenuController::class, 'show'])->name('menu.show');

// Dashboard (must be logged in)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{item}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{cartItem}', [CartController::class, 'update'])
    ->middleware('auth')->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Checkout
Route::post('/checkout', [CheckoutController::class, 'checkout'])
    ->middleware('auth')
    ->name('checkout');

// Admin panel
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function () {
    Route::resource('items', AdminItemController::class);
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
});

// Auth routes
if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}
