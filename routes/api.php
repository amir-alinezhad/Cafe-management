<?php

use App\Http\Controllers\MenuItemUsedController;
use App\Http\Controllers\ProductsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
//Route::get('/test', [TestController::class, 'SefareshGiri']);
Route::post('/settings/ingredients', [MenuItemUsedController::class, 'store']);
