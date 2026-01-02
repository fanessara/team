<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/belanja', 'shop')->name('shop');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::get('/keranjang', 'cart')->name('cart');
});
