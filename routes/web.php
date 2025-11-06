<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/tentang-kami', function () {
    return view('tentangkami');
})->name('tentang');

Route::get('/layanan-kami', function () {
    return view('layanankami');
})->name('layanan');

Route::get('/artikel', function () {
    return view('artikel');
})->name('artikel');

Route::get('/hubungi-kami', function () {
    return view('hubungikami');
})->name('hubungi');
