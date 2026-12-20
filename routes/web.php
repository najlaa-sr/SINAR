<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MutationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/dashboard'));

Route::view('/login', 'auth.login')->name('login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::view('/items', 'items.index')->name('items.index');
Route::get('/mutations', [MutationController::class, 'index'])->name('mutations.index');
Route::view('/mutations/create', 'mutations.form')->name('mutations.create');
Route::view('/categories', 'masters.categories')->name('categories.index');
Route::view('/locations', 'masters.locations')->name('locations.index');
Route::view('/suppliers', 'masters.suppliers')->name('suppliers.index');
