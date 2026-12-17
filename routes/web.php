<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/categories', 'masters.categories')->name('categories');
Route::view('/locations', 'masters.locations')->name('locations');
