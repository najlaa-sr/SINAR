<?php

use Illuminate\Support\Facades\Route;

HEAD
Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/categories', 'masters.categories')->name('categories');
Route::view('/locations', 'masters.locations')->name('locations');

Route::get('/', fn () => redirect('/dashboard'));

Route::view('/login', 'auth.login')->name('login');
Route::view('/dashboard', 'dashboard.index')->name('dashboard');
Route::view('/items', 'items.index')->name('items.index');
Route::view('/mutations', 'reports.mutations')->name('mutations.index');
Route::view('/mutations/create', 'mutations.form')->name('mutations.create');
Route::view('/categories', 'masters.categories')->name('categories.index');
Route::view('/locations', 'masters.locations')->name('locations.index');
Route::view('/suppliers', 'masters.suppliers')->name('suppliers.index');
e1615190b600320a356ef06b8472219e0089ad37
