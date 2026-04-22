<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BmiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.index');
})->name('home');

Route::get('/service', function () {
    return view('service.index');
})->name('service');

Route::get('/contact', function () {
    return view('contact.index');
})->name('contact');

Route::get('/about', function () {
    return view('about.index');
})->name('about');



Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'registerUser']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'loginUser']);

Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::post('/logout', [AuthController::class, 'logoutUser'])->name('logout');

Route::post('/bmi/store', [BmiController::class, 'store'])->name('bmi.store');