<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PhotoController;


Route::get('/greeting', [WelcomeController::class, 'greeting']);

// Rute Praktikum Sebelumnya (Opsional, agar tidak error)
Route::get('/hello', [WelcomeController::class, 'hello']);
Route::get('/world', function () {
    return 'World';
});

// Rute Praktikum 3 - Controller (Halaman 8-9)
Route::get('/', [PageController::class, 'index']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/articles/{id}', [PageController::class, 'articles']);

// Rute Resource (Halaman 10) - Pakai salah satu saja
Route::resource('photos', PhotoController::class)->only([
    'index', 'show'
]);