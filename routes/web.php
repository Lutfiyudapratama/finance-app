<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('.pages.login');
});

Route::post('/', function () {
    return redirect('/home');
});

Route::get('/home', function () {
    return view('.pages.home');
});

Route::get('/dashboard', function () {
    return view('pages.dashboard');
});



