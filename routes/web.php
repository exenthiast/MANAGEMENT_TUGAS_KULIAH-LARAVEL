<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DaftugController;
use App\Http\Controllers\ProfilController;

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/daftar-tugas', [DaftugController::class, 'index'])->name('daftar-tugas');
Route::get('/jadwal-kuliah', [ProfilController::class, 'index'])->name('jadwal-kuliah');
Route::get('/kalender', [ProfilController::class, 'index'])->name('kalender');
Route::get('/tambah-tugas', [ProfilController::class, 'index'])->name('tambah-tugas');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/logout', [ProfilController::class, 'index'])->name('logout');