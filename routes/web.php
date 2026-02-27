<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [PostController::class, 'index'])->name('login');
    Route::post('/login', [PostController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');
    Route::post('/logout', [PostController::class, 'logout'])->name('logout');
});

//And try kani 
//admin@example.com
//password