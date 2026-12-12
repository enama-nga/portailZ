<?php

use App\Http\Controllers\EnvironmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');
Route::get('/environments', [EnvironmentController::class, 'index'])->name('environments.index');
