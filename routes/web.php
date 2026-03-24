<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdusController;

// Redirect root to product list
Route::get('/', fn () => redirect()->route('produse.index'));

// CRUD resource routes for products (web)
Route::resource('produse', ProdusController::class)
	->parameters(['produse' => 'produs']);

// JSON API endpoint
Route::get('/api/produse', [ProdusController::class, 'apiIndex'])->name('produse.api');
