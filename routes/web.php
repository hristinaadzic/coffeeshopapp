<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/coffee', [\App\Http\Controllers\CoffeeController::class, 'index'])->name('coffee');
Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'index'])->name('contact');
