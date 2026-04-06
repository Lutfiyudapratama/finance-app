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
Route::get('/transaction/create', function () {
    return view('pages.transaksicreate');
});
Route::get('/transaction/edit/{id}', function ($id) {
    return view('pages.edittransaksi', ['id' => $id]);
});



