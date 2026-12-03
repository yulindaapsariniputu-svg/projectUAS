<?php

use App\Http\Controllers\YulindaController;
use App\Http\Controllers\sayaController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/yulinda', [YulindaController::class, 'index'])->name('yulinda');
Route::get('/about', [sayaController::class, 'index'])->name('about');
require __DIR__.'/settings.php';
