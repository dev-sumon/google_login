<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/image', [HomeController::class, 'image'])->name('image');
Route::post('/upload-image', [HomeController::class, 'uploadImage'])->name('upload-image');



Route::get('auth/google', [GoogleController::class,'redirectToGoogle'])->name('redirect.google');
Route::get('auth/google/callback', [GoogleController::class,'handleGoogleCallback']);


Route::get('/demo', [HomeController::class,'demo'])->name('demo');
Route::get('/makeArray', [HomeController::class,'makeArray'])->name('makeArray');