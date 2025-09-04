<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/profilDesa', function () {
    return view('profil_desa');
});
Route::get('/text', function () {
    return view('text');
});

Route::get('/infografis', function () {
    return view('infografis');
});

Route::get('/home', [Home::class, 'index'])->name('home');
