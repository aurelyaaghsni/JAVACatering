<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Rute Halaman Utama
Route::get('/', [ProductController::class, 'index'])->name('home');

// Rute Halaman Katalog (INI YANG KURANG)
Route::get('/menu', [ProductController::class, 'allMenu'])->name('product.all');

// Rute Detail Produk
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.detail');