<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('Home');
})->name('home');
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/shop', function () {
    return view('shop');
})->name('shop');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class,'registerdata'])->name('registerdata');