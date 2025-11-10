<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Categories;
use App\Livewire\Dashboard;
use App\Livewire\Tags;
use App\Livewire\Posts;

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';


Route::get('/', Dashboard::class)->name('/')
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';


Route::get('/', Dashboard::class)->name('/');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); // o a donde quieras
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', Dashboard::class)->name('/');
    Route::get('/categories', Categories::class)->name('categories.index');
    Route::get('/tags', Tags::class)->name('tags.index');
    Route::get('/posts', Posts::class)->name('posts.index');


});
