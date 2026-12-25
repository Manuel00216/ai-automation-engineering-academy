<?php

use App\Http\Controllers\ShowSession;
use Illuminate\Support\Facades\Route;

// Sign-in, registration, sign-out and password change routes come from Fortify.

Route::view('/', 'pages.welcome')->name('welcome');

Route::middleware('auth')->group(function () {
    // The page itself sends an enrolled learner on to Home.
    Route::view('/enroll', 'pages.enroll')->name('enroll');
    Route::view('/home', 'pages.home')->middleware('enrolled')->name('home');
    Route::view('/learn', 'pages.learn')->middleware('enrolled')->name('learn');
    Route::get('/learn/{lesson}', ShowSession::class)->middleware('enrolled')->where('lesson', '[A-Za-z0-9-]+')->name('session');
    Route::view('/profile', 'pages.profile')->name('profile');
});
