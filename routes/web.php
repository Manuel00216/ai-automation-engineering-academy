<?php

use Illuminate\Support\Facades\Route;

// Sign-in, registration, sign-out and password change routes come from Fortify.

Route::view('/', 'pages.welcome')->name('welcome');

Route::middleware('auth')->group(function () {
    Route::view('/home', 'pages.home')->name('home');
    Route::view('/profile', 'pages.profile')->name('profile');
});
