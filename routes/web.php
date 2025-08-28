<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index-3');
});

Route::get('/maintenance', function () {
    return view('404');
});

Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/blog-details', function () {
    return view('blog-details');
});

Route::get('/blog-grid', function () {
    return view('blog-grid');
});

Route::get('/coaching-details', function () {
    return view('coaching-details');
});

Route::get('/coaching', function () {
    return view('coaching');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/countrie-details', function () {
    return view('countrie-details');
});

Route::get('/countrie', function () {
    return view('countrie');
});

Route::get('/faq', function () {
    return view('faq');
});

