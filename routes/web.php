<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Categories;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/categories', Categories::class)->name('categories.index');


