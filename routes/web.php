<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');
Route::livewire('/', 'pages::home')->name('home');

Route::livewire('/category/{id}', 'pages::category.show')->name('category.show');

// Route::resource('/category', CategoryController::class);