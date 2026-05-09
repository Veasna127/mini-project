<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/index', function() {
    return view('index');
})->name('index');

Route::get('/menu', function() {
    return view('menu');
})->name('menu');

Route::get('/contact', function() {
    return view('contact');
})->name('contact');

Route::get('/about', function(){
    return view('about');
})->name('about');

Route::get('/cart', function(){
    return view('cart');
})->name('cart');


