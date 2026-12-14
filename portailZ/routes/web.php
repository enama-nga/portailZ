<?php


use App\Http\Controllers\DataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PartenaireController;
use App\Http\Controllers\EnvironmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    return view('welcome');
}); */


// Public / Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Protected Routes (Authenticated Users Only)
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');

    Route::get('/environments', [EnvironmentController::class, 'index'])->name('environments.index');
    Route::get('/partenaires', [PartenaireController::class, 'index'])->name('partenaires.index');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/data', [DataController::class, 'index'])->name('data.index');
    Route::get('/data/create', [DataController::class, 'create'])->name('data.create');
    Route::post('/data', [DataController::class, 'store'])->name('data.store');
});



