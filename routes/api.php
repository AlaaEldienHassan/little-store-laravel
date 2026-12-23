<?php

use App\Http\Controllers\api\admin\categoryController;
use App\Http\Controllers\api\admin\orderController;
use App\Http\Controllers\api\admin\ProductController;
use App\Http\Controllers\api\admin\usersController;
use App\Http\Controllers\api\authController;
use App\Http\Controllers\api\customer\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [authController::class, 'register']);
Route::post('/login', [authController::class, 'login']);
Route::post('/logout', [authController::class, 'logout'])->middleware('auth:sanctum');

Route::prefix('admin')
    ->controller(ProductController::class)
    ->middleware(['auth:sanctum', 'admin'])
    ->group(function () {
        Route::get('/products', 'index');
        Route::get('/products/{id}', 'show');
        Route::post('/products', 'store');
        Route::put('/products/{id}', 'update');
        Route::delete('/products/{id}', 'destroy');
    });


Route::prefix('admin')
    ->controller(orderController::class)
    ->middleware(['auth:sanctum', 'admin'])
    ->group(function () {
        Route::get('orders', 'index');
        Route::get('orders/{id}', 'show');
        Route::put('orders/{id}', 'update');
    });


Route::prefix('admin')
    ->controller(usersController::class)
    ->middleware(['auth:sanctum', 'admin'])
    ->group(function () {
        Route::get('users', 'index');
        Route::post('users', 'store');
        Route::get('users/{id}', 'update');
        Route::delete('users/{id}', 'destroy');
    });


Route::prefix('admin')
    ->controller(categoryController::class)
    ->middleware(['auth:sanctum', 'admin'])
    ->group(function () {
        Route::get('category', 'index');
        Route::post('category', 'store');
        Route::delete('category/{id}', 'destroy');
    });




//////////////////////////////////////////////////////////////////////////////////

Route::prefix('customer')
    ->controller(ProductController::class)
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('products', 'index');
        Route::get('products/{id}', 'show');
    });

Route::prefix('customer')
    ->controller(CartController::class)
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('CartItem', 'index');
        Route::post('cartitem', 'store');
        Route::put('cartitem/{id}', 'update');
        Route::delete('cartitem/{id}', 'destroy');
    });