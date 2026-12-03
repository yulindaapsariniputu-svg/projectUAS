<?php

use App\Http\Controllers\YulindaController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\sayaController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
