<?php

use App\Http\Controllers\CustomersController;
use App\Http\Controllers\EloquentExamplesController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/eloquent', [EloquentExamplesController::class, 'index'])->name('eloquent');

Route::get('/customers/data', [CustomersController::class, 'data'])->name('customers.data');
Route::post('/customers/delete', [CustomersController::class, 'destroyMany'])->name('customers.destroyMany');

Route::resource('customers', CustomersController::class)->except(['destroy']);
