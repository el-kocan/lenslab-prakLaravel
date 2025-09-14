<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LensLabController;

// Route untuk halaman utama
Route::get('/', [LensLabController::class, 'index']);

// Route untuk landing page  
Route::get('/landing', [LensLabController::class, 'index']);

// Route untuk halaman catalog
Route::get('/catalog', [LensLabController::class, 'catalog']);

// Route untuk halaman about
Route::get('/about', [LensLabController::class, 'about']);

// Resource Routes untuk CRUD items (otomatis generate semua route CRUD)
Route::resource('items', LensLabController::class);

