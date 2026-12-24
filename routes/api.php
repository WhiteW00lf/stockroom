<?php

use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{product}', [ProductController::class, 'update']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('products/{product}/supplier', [ProductController::class, 'getSupplier']);
Route::post('products/{product}/supplier', [ProductController::class, 'AttachSupplier']);
