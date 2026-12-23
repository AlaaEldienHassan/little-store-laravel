<?php

use App\Http\Controllers\admin\category\CategorieController;
use App\Http\Controllers\admin\order\orderController;
use App\Http\Controllers\admin\overviewController;
use App\Http\Controllers\admin\product\ProductController;
use App\Http\Controllers\admin\user\userController;
use App\Http\Controllers\customer\CartController;
use App\Http\Controllers\customer\homeController;
use App\Http\Controllers\customer\ProductController as CustomerProductController;
use App\Http\Controllers\customer\OrderController as CustomerOrderController;
use App\Http\Controllers\customer\ProfileController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {

    if (auth()->user() && auth()->user()->is_admin()) {
        return redirect()->route('dashboard.index.admin');
    }

    return app(homeController::class)->index();

})->name('home');


Route::get('/lang_change/{locale}', function (Request $request, $locale) {

    if (!in_array($locale, ['en', 'ar'])) {
        abort(403);
    }

    $request->session()->put('locale', $locale);
    return redirect()->back();

})->name('lang');


Route::middleware(['auth', 'admin'])->group(function () {
    Route::controller(overviewController::class)->group(function () {
        Route::get('/index/dashboard', 'index')->name('dashboard.index.admin');

    });
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::controller(CategorieController::class)->group(function () {

        Route::get('/categories', 'index')->name('category.index.admin');
        Route::post('/categories/store', 'store')->name('category.store.admin');
        Route::delete('/categories/delete/{id}', 'destroy')->name('category.delete.admin');
    });
});




Route::middleware(['auth', 'admin'])->group(function () {
    Route::controller(ProductController::class)->group(function () {

        Route::get('/products', 'index')->name('products.index.admin');

        Route::get('/products/create', 'create')->name('products.create.admin');
        Route::post('/products/store', 'store')->name('products.store.admin');

        Route::get('products/edit/{id}', 'edit')->name('products.edit.admin');
        Route::put('products/{id}', 'update')->name('products.update.admin');

        Route::delete('products/delete/{id}', 'destroy')->name('products.delete.admin');


    });
});



Route::middleware(['auth', 'admin'])->group(function () {
    Route::controller(userController::class)->group(function () {
        Route::get('/users', 'index')->name('users.index.admin');

        Route::get('/users/create', 'create')->name('users.create.admin');
        Route::post('/users/store', 'store')->name('users.store.admin');

        Route::get('users/edit/{id}', 'edit')->name('users.edit.admin');
        Route::put('users/{id}', 'update')->name('users.update.admin');

        Route::delete('users/delete/{id}', 'destroy')->name('users.destroy.admin');

    });
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::controller(orderController::class)->group(function () {
        Route::get('/orders', 'index')->name('orders.index.admin');
        Route::get('/orders/show/{id}', 'show')->name('orders.show.admin');

        Route::put('/orders/update/{id}', 'update')->name('orders.update.admin');
        Route::delete('/orders/delete/{id}', 'destroy')->name('orders.destroy');
    });
});



/// customers

Route::middleware('auth')->group(function () {
    Route::controller(CustomerProductController::class)->group(function () {
        Route::get('/shop', 'index')->name('shop.index');
        Route::get('/products/{id}', 'show')->name('products.show');

    });
});

Route::middleware('auth')->group(function () {
    Route::controller(CustomerOrderController::class)->group(function () {
        Route::get('/orders/customer', 'index')->name('orders.index');
        Route::get('/orders/{id}', 'show')->name('orders.show');

    });
});

Route::middleware('auth')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('account', 'index')->name('account.index');
        Route::put('/account', 'update')->name('account.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::controller(CartController::class)->group(function () {

        Route::get('cart/index', 'index')->name('cart.index');
        Route::post('cart/{id}', 'store')->name('cart.store');
        Route::delete('delete/cart/{id}', 'destroy')->name('cart.delete');

        Route::get('checkout', 'checkout')->name('checkout');
        Route::post('checkout', 'placeOrder')->name('checkout.store');

    });
});