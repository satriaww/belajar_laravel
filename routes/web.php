<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () 
    $data = [
        'name' => 'ambatukam',
        'asal' => 'ngawi',
        'usia' => '48',
    ];
    return view('pages.contact');
);

Route::get('/beranda', function () {
    return view('pages.beranda');
});