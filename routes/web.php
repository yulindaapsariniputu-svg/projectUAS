<?php

use App\Http\Controllers\YulindaController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\sayaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LayananController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/yulinda', [YulindaController::class, 'index'])->name('yulinda');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::resource('/order', OrderController::class)->except(['show']);
Route::resource('/layanan', LayananController::class);
Route::resource('/admin', AdminController::class);
Route::get('/saya', [sayaController::class, 'index'])->name('saya');
Route::get('/saya2', [sayaController::class, 'index'])->name('saya2');

require __DIR__.'/settings.php';
