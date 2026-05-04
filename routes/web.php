<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController; // Tambahkan ini di atas

// Halaman Home, About, Education tetap seperti sebelumnya
Route::get('/', function () { return view('pages.home'); })->name('home');
Route::get('/about', function () { return view('pages.about'); })->name('about');
Route::get('/education', function () { return view('pages.education'); })->name('education');

// SEKARANG: Halaman Project memanggil Controller
Route::get('/project', [ProjectController::class, 'index'])->name('project');