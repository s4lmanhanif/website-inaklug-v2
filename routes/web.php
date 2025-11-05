<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang');

Route::get('/layanan-kami', function () {
    return view('layanan-kami');
})->name('layanan');

Route::get('/artikel', function () {
    return view('artikel');
})->name('artikel');

Route::get('/hubungi-kami', function () {
    return view('hubungi-kami');
})->name('hubungi');