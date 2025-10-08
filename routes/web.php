<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProfileSekolahController;
use App\Http\Controllers\EskulController;
use App\Http\Controllers\GaleriController;


Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/profile', [ProfileSekolahController::class, 'index'])->name('profile');
Route::get('/eskul', [EskulController::class, 'index'])->name('eskul');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');

