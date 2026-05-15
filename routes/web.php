<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\GalleryController as AdminGallery;

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProductController;
use App\Http\Controllers\Public\GalleryController;

Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

Route::get('/', [HomeController::class, 'index']);

Route::get('/produk', [ProductController::class, 'index']);

Route::get('/produk/{id}', [ProductController::class, 'detail']);

Route::get('/galeri', [GalleryController::class, 'index']);

Route::prefix('admin')->group(function () {

    Route::get('/login', [AuthController::class, 'login']);

    Route::post('/login', [AuthController::class, 'authenticate']);

    Route::middleware(['auth', 'admin'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::resource('/products', AdminProduct::class);

        Route::resource('/galleries', AdminGallery::class);

        Route::post('/logout', [AuthController::class, 'logout']);

    });

});