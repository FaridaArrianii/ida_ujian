<?php

use Illuminate\Support\Facades\Route;

Route::get('/index', function () {
    return view('index');
});
Route::get('/Ekstrakurikuler', function () {
    return view('Ekstrakurikuler');
});
Route::get('/Galeri', function () {
    return view('Galeri');
});
Route::get('/Profil', function () {
    return view('Profil');
});
Route::get('/Berita', function () {
    return view('Berita');
});
Route::get('/Berita2', function () {
    return view('Berita2');
});
Route::get('/Jurusan', function () {
    return view('Jurusan');
});
