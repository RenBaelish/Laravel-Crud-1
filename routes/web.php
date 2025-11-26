<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'index'])->name('index.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('index.create');
Route::post('/produk/store', [ProdukController::class, 'store'])->name('index.store');
Route::get('/produk/edit/{id}', [ProdukController::class, 'edit'])->name('index.edit');
Route::put('/produk/update/{id}', [ProdukController::class, 'update'])->name('index.update');
Route::delete('/produk/delete/{id}', [ProdukController::class, 'destroy'])->name('index.destroy');
