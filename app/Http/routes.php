<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Controller;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Home page route
Route::get('/home', [Controller::class, 'showHomeForm'])->name('home');

// Store demande
Route::post('demande', [Controller::class, 'storeDemande'])->name('demande.store');
