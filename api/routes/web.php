<?php

use Illuminate\Support\Facades\Route;

Route::get('/api/test', function () {
    return view('welcome');
});
