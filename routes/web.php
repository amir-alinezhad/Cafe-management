<?php

use App\Http\Controllers\orderingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\MenuItemsController;
use App\Http\Controllers\MenuItemUsedController;
use App\Http\Controllers\InAndOutFlowController;
use App\Http\Controllers\TestController;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/store/products', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/store/products', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/products/edit/{product}', [ProductsController::class, 'edit'])->name('products.edit');
    Route::delete('/products/delete/{product}', [ProductsController::class, 'destroy'])->name('products.destroy');
    Route::put('/products/update/{product}', [ProductsController::class, 'update'])->name('products.update');

    Route::get('/items/create', [MenuItemUsedController::class, 'ShowCreate'])->name('items.create');
    Route::post('/items/store', [MenuItemUsedController::class, 'storeItem'])->name('items.store');
    Route::get('/items/list', [MenuItemsController::class, 'index'])->name('items.index');
    Route::get('/items/calculating/{menuItem}', [MenuItemUsedController::class, 'calculating']);
    Route::get('/settings/ingredients', [MenuItemUsedController::class, 'create'])->name('ingredients.create');
    Route::post('/settings/ingredients', [MenuItemUsedController::class, 'store'])->name('ingredients.store');
    Route::get('/items/{id}/edit', [MenuItemsController::class, 'edit'])->name('items.edit');
    Route::put('/items/{id}', [MenuItemsController::class, 'update'])->name('items.update');
    Route::delete('/items/{id}', [MenuItemsController::class, 'destroy'])->name('items.destroy');

    Route::get('/products/list', [InAndOutFlowController::class, 'getProductList'])->name('products.list');
    Route::get('/products/{id}/unit', [InAndOutFlowController::class, 'getProductUnit'])->name('products.unit');
    Route::get('/check-in-out-form', [InAndOutFlowController::class, 'index'])->name('products.flow.index');
    Route::post('/check-in-out-form', [InAndOutFlowController::class, 'store'])->name('products.flow.store');
    Route::get('/products/flows/list', [InAndOutFlowController::class, 'list']);
    Route::delete('/products/flows/{id}', [InAndOutFlowController::class, 'destroy']);
    Route::get('/order/create', [OrderingController::class, 'create'])->name('orders.showForm');
    Route::post('/order/create', [OrderingController::class, 'store'])->name('orders.store');
    Route::get('/orders/daily', [OrderingController::class, 'dailyOrdersPage'])->name('orders.daily.page');
    Route::get('/orders/daily/data', [OrderingController::class, 'getDailyOrders'])->name('orders.daily.data');
    Route::get('/orders/{order}/edit', [OrderingController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}/update', [OrderingController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}/delete', [OrderingController::class, 'destroy'])->name('orders.destroy');
    Route::get('/personals/list', [OrderingController::class, 'personalsList'])->name('personals.list');
    Route::get('/personals/orders/daily', [OrderingController::class, 'dailyOrdersPersonalsPage'])->name('personals.orders.daily.page');
    Route::get('/personals/orders/daily/data', [OrderingController::class, 'personalsOrders'])->name('personals.order');
    Route::delete('personals/orders/{order}/delete', [OrderingController::class, 'delete'])->name('orders.destroy');

});


Route::post('/test', [TestController::class, 'moz']);
//Route::get('/products/edit/{product}', [ProductsController::class, 'edit'])->name('products.edit');

//Route::get('/orders/daily', [OrderingController::class, 'dailyOrdersPage'])->name('orders.daily.page');
//Route::get('/orders/daily/data', [OrderingController::class, 'getDailyOrders'])->name('orders.daily.data');
//Route::get('/orders/{order}/edit', [OrderingController::class, 'edit'])->name('orders.edit');
//Route::put('/orders/{order}/update', [OrderingController::class, 'update'])->name('orders.update');
//Route::delete('/orders/{order}/delete', [OrderingController::class, 'destroy'])->name('orders.destroy');
//Route::get('/personals/list', [OrderingController::class, 'personalsList'])->name('personals.list');
//Route::get('/personals/orders/daily', [OrderingController::class, 'dailyOrdersPersonalsPage'])->name('personals.orders.daily.page');
//Route::get('/personals/orders/daily/data', [OrderingController::class, 'personalsOrders'])->name('personals.order');
//Route::delete('personals/orders/{order}/delete', [OrderingController::class, 'delete'])->name('orders.destroy');
