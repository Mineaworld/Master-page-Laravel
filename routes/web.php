<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;

// Home page
Route::get('/', [PagesController::class, 'home'])->name('home');

// About page
Route::get('/about', [PagesController::class, 'about'])->name('about');

// Blog page
Route::get('/blog', [PagesController::class, 'blog'])->name('blog');

// Contact pages
Route::get('/contact', [PagesController::class, 'contact'])->name('contact');
Route::post('/contact', [PagesController::class, 'storeContact'])->name('contact.store');
