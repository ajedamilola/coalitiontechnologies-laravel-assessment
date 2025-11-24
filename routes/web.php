<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductController::class);

// Export routes
Route::get('/products/export/{format}', [ProductController::class, 'export'])
    ->name('products.export')
    ->where('format', 'json|xml');
