<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/products', [ProductController::class, 'index'])->name('api.products.index');
Route::get('/api/products/{id}', [ProductController::class, 'show'])->name('api.products.show');
Route::post('/api/products', [ProductController::class, 'store'])->name('api.products.store');
Route::put('/api/products/{id}', [ProductController::class, 'update'])->name('api.products.update');
Route::delete('/api/products/{id}', [ProductController::class, 'destroy'])->name('api.products.destroy');
