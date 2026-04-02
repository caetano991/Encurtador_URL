<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UrlController;

Route::get('/', [UrlController::class, 'index'])->name('url.index');

Route::post('/', [UrlController::class, 'store'])->name('url.store');