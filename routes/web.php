<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});
Route::get('/products', function () {
    return view('products');
});
Route::get('/gallery', function () {
    return view('gallery');
});
Route::get('/blogs', function () {
    return view('blogs');
});
Route::get('/faq', function () {
    return view('faq');
});
Route::get('/terms-and-conditions', function () {
    return view('terms');
});
Route::get('/privacy-policy', function () {
    return view('privacy');
});
Route::get('/food-and-safety-policy', function () {
    return view('food-safety');
});
Route::get('/disclaimers', function () {
    return view('disclaimers');
}); 

Route::get('/services', function () {
    return view('services');
});