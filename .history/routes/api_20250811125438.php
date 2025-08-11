<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/api/products', [ProductController::class, 'index'])->name('api.products.index');
Route::post('/api/products', [ProductController::class, 'store'])->name('api.products.store');
Route::get('/api/products/{id}', [ProductController::class, 'show'])->name('api.products.show');
Route::put('/api/products/{id}', [ProductController::class, 'update'])->name('api.products.update');
Route::delete('/api/products/{id}', [ProductController::class, 'destroy'])->name('api.products.destroy');
