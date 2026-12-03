<?php

use App\Http\Controllers\YulindaController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/yulinda', [YulindaController::class, 'index'])->name('yulinda');

require __DIR__.'/settings.php';
