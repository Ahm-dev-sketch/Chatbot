<?php

use Illuminate\Support\Facades\Route;

// ✅ Halaman publik
Route::view('/', 'welcome')->name('welcome');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// ✅ Halaman chat
// (frontend akan cek token dari localStorage)
Route::view('/chat', 'chat.index')->name('chat');
