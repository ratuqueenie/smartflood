<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Smartflood;
use App\Http\Controllers\Sensor;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return 'home,halaman utama';
});

Route::get('/tentang', function () {
    return 'tentang,informasi';
});

Route::get('/sensor', function () {
    return 'sensor';
});