<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('user.home');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // HOME ROUTES
    Route::get('/home', [AdminController::class, 'home'])->name('home');

    // USER ROUTES
    Route::get('/user', [AdminController::class, 'user'])->name('user');
    Route::post('/user/store', [AdminController::class, 'userStore'])->name('user.store');
    Route::put('/user/update/{id}', [AdminController::class, 'userUpdate'])->name('user.update');
    Route::delete('/user/delete/{id}', [AdminController::class, 'userDestroy'])->name('user.delete');

    // PACKAGE ROUTES
    Route::get('/package', [AdminController::class, 'package'])->name('package');
    Route::post('/package/store', [AdminController::class, 'packageStore'])->name('package.store');
    Route::put('/package/update/{id}', [AdminController::class, 'packageUpdate'])->name('package.update');
    Route::delete('/package/delete/{id}', [AdminController::class, 'packageDestroy'])->name('package.delete');

    // CART ROUTES
    Route::get('/cart', [AdminController::class, 'cart'])->name('cart');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    // HOME ROUTES
    Route::get('/home', [UserController::class, 'userHome'])->name('home');

    // CART ROUTES
    Route::get('/cart', [UserController::class, 'cart'])->name('cart');
    Route::post('/cart/store', [UserController::class, 'cartStore'])->name('cart.store');
    Route::post('/cart/update', [UserController::class, 'cartUpdate'])->name('cart.update');
    Route::post('/cart/remove', [UserController::class, 'cartRemove'])->name('cart.remove');
    Route::post('/cart/clear', [UserController::class, 'cartClear'])->name('cart.clear');
});

require __DIR__.'/auth.php';
