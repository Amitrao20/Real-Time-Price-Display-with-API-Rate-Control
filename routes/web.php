<?php

use App\Http\Controllers\CryptoPriceController;
use Illuminate\Support\Facades\Route;

// Crypto Price Tracker Routes
Route::get('/', [CryptoPriceController::class, 'index'])->name('crypto.index');

// API Routes for AJAX calls
Route::get('/api/crypto/price', [CryptoPriceController::class, 'getPrice'])->name('api.crypto.price');
Route::get('/api/crypto/current', [CryptoPriceController::class, 'getCurrentPrice'])->name('api.crypto.current');
Route::get('/api/crypto/quota', [CryptoPriceController::class, 'getQuota'])->name('api.crypto.quota');
Route::post('/api/crypto/update', [CryptoPriceController::class, 'manualUpdate'])->name('api.crypto.update');
