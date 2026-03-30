<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Semua menu diarahkan ke halaman proses
Route::get('/proses', function () {
    return view('proses');
})->name('proses');
