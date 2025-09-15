<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.master');
});

Route::get('/test-tailwind', function () {
    return view('test-tailwind');
});
