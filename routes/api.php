<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/products/index', [ProductController::class, 'index'])->name('api.products.index');
Route::post('/products', [ProductController::class, 'store'])->name('api.products.store');
Route::get('/products/{name}', [ProductController::class, 'show'])->name('api.products.show');
Route::post('/products/{id}', [ProductController::class, 'update'])->name('api.products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('api.products.destroy');
