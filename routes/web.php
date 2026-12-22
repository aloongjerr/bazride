<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

//Route::get('/', function () {
//    dd(1);
//});
Route::view('/', 'coming-soon')->name('coming-soon');
