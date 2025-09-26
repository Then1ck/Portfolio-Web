<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/aboutMe', function () {
    return view('aboutMe');
});

Route::get('/home', function () {
    return view('home');
});
