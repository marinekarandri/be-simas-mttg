<?php

use Illuminate\Support\Facades\Route;


Route::view('/dashboard', 'dashboard')->middleware(['auth','verified'])->name('dashboard');

Route::view('/', 'home');
Route::view('/mosque', 'mosque');



