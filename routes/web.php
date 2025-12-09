<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// 1. Landing Page (Welcome)
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

// 2. Products Page
Route::get('/products', function () {
    return Inertia::render('Products');
})->name('products');

// 3. About Us Page
Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

// 4. Contact Us Page
Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');