<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;


// routes/web.php
Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/checkout/{product}', [StoreController::class, 'checkout'])->name('checkout');
Route::post('/checkout/{product}', [StoreController::class, 'processCheckout'])->name('checkout.process');
