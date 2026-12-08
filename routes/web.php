<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\CatalogActionController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Filesystem\Filesystem;

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.submit');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductCatalogController::class, 'index'])
    ->name('products.index');

Route::post('/cart/add', [CatalogActionController::class, 'addToCart'])
    ->name('cart.add');

Route::post('/wishlist/toggle', [CatalogActionController::class, 'toggleWishlist'])
    ->name('wishlist.toggle');

Route::get('/setup-storage-link', function () {
    Artisan::call('storage:link');
    return nl2br(Artisan::output());
});

Route::get('/fix-storage-link', function () {
    $link = public_path('storage');
    (new Filesystem())->delete($link);
    Artisan::call('storage:link');
    return nl2br(Artisan::output());
});