<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FakultasController; // Tambahkan import Controller Fakultas
use App\Http\Controllers\ProdiController;    // Tambahkan import Controller Prodi

Route::get('/', function () {
    return view('welcome');
});

// Tambahkan route untuk CRUD di bawah sini
Route::resource('fakultas', FakultasController::class);
Route::resource('prodi', ProdiController::class);