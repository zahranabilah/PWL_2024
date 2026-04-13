<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController; 
use Illuminate\Http\Request;

Route::get('/hello', [WelcomeController::class, 'hello']);

Route::get('/hello', function () {
    return 'Hello World';
});
Route::get('/world', function () {
    return 'World';
});
Route::get('/', function () {
    return 'Selamat Datang';
});
Route::get('/about', function () {
    return 'NAMA : ZAHRA NABILAH <br> NIM : 24552021018';
});
Route::get('/user/{zahra}', function ($name) {
    return 'Nama Saya ' . $name;
});
Route::get('/posts/{post}/comments/{comment}', function ($postId, $commentId) {
    return 'Pos ke: ' . $postId . " Komentar ke: " . $commentId;
});
Route::get('/articles/{id}', function ($id) {
    return "Halaman Artikel dengan ID " . $id;
});
Route::get('/user/{name?}', function ($name = 'john') {
    return 'Nama saya ' . $name;
});
//route name
Route::get('/user/profile', function () {
    return 'Ini adalah halaman profil pengguna.';
})->name('profile');
//route Group dan Route Prefixes
Route::prefix('admin')->group(function () {
    Route::get('/user', function () {
        return "Halaman User Admin";
    });
    Route::get('/post', function () {
        return "Halaman Post Admin";
    });
    Route::get('/event', function () {
        return "Halaman Event Admin";
    });
});
//route prefix
Route::prefix('admin')->group(function () {
    Route::get('/user', function () {
        return "Halaman User Admin";
    });
    Route::get('/post', function () {
        return "Halaman Post Admin";
    });
    Route::get('/event', function () {
        return "Halaman Event Admin";
    });
});
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/articles/{id}', [PageController::class, 'articles']);
use App\Http\Controllers\PhotoController;

Route::resource('photos', PhotoController::class);
Route::resource('photos', PhotoController::class)->only([
    'index', 'show'
]);
//praktikum 3
Route::get('/greeting', function () {
    return view('hello', ['name' => 'zahra nabilah']);
});