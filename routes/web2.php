<?php

use App\Http\Controllers\YulindaController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\sayaController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/yulinda', [YulindaController::class, 'index'])->name('yulinda');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::get('/saya', [sayaController::class, 'index'])->name('saya');
Route::get('/saya2', [sayaController::class, 'index'])->name('saya2');

