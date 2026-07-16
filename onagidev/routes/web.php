<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landingpage/index');
});

Route::get('/about', function () {
    return view('landingpage/about');
});
