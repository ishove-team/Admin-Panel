<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/admin/form', function () {
    return view('forms');
});


Route::get('/admin/profile', function () {
    return view('profile');
});


Route::get('/admin/dropzone', function () {
    return view('dropzone');
});



Route::get('/admin/table', function () {
    return view('table');
});


