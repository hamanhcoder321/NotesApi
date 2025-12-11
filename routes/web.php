<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/notes-ui', function () {
    return view('notes-ui');
});

