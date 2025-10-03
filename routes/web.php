<?php

use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', function () {
    return view('stock-upload');
});

Route::get('/upload', function () {
    return view('stock-upload');
});
