<?php

use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// homepage
Route::get('/', [PublicController::class, 'welcome'])->name('welcome');

// CRUD
Route::get('/products/form', [ProductsController::class, 'form'])->name('form')->middleware('auth');
Route::post('/products/submit-form', [ProductsController::class, 'submitForm'])->name('submit-form');

Route::get('/products/index', [ProductsController::class, 'productList'])->name('index');
Route::get('/products/detail/{product}', [ProductsController::class, 'productDetail'])->name('detail');
Route::get('/products/edit/{product}', [ProductsController::class, 'edit'])->name('edit');
Route::put('/products/update/{product}', [ProductsController::class, 'update'])->name('update');
Route::delete('/products/delete/{product}', [ProductsController::class, 'destroy'])->name('delete');

Route::get('/user/profile', [PublicController::class, 'profile'])->name('profile')->middleware('auth');