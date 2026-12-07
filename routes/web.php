<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

// Home page
Route::get('/', [ProductController::class, 'home'])
    ->name('home');

// Shop page
Route::get('/shop', [ProductController::class, 'shop'])
    ->name('shop');

// Categories page
Route::get('/categories', [ProductController::class, 'categories'])
    ->name('categories.index');

// Product management list
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// Shopping Cart Routes
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/cart/update/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::delete('/cart/clear', [CartController::class, 'clear'])
    ->name('cart.clear');

// Product management routes
Route::resource('products', ProductController::class)
    ->except(['index']);