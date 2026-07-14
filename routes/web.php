<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Route halaman utama Komite SPKN. Data diolah di HomeController
| agar bisa mudah dihubungkan ke database / API nanti.
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');