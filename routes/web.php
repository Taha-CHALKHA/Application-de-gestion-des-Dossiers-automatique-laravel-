<?php
Route::get('/dossiers/word/{type}', 'Controller@showWordModels')->name('dossiers.word');
Route::get('/dossiers/word/{type}/download/{filename}', 'Controller@generateWord')->name('dossiers.word.download');

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\AdminController;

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

// Mes dossiers utilisateur
Route::middleware(['auth'])->group(function () {
    Route::get('/mes-dossiers', [Controller::class, 'mesDossiers'])->name('mes.dossiers');
    Route::get('/mes-dossiers/{id}/edit', [Controller::class, 'editDemande'])->name('mes.dossiers.edit');
    Route::post('/mes-dossiers/{id}/update', [Controller::class, 'updateDemande'])->name('mes.dossiers.update');
    Route::delete('/mes-dossiers/{id}/delete', [Controller::class, 'deleteDemande'])->name('mes.dossiers.delete');
    Route::get('/mes-dossiers/{id}/word/{filename?}', [Controller::class, 'generateWordById'])->name('mes.dossiers.word');
    Route::get('/mes-dossiers/{id}/show', [Controller::class, 'showDemande'])->name('mes.dossiers.show');
    Route::get('/mes-dossiers/{id}/word-view/{filename}', [Controller::class, 'viewWordById'])->name('mes.dossiers.word.view');
    Route::get('/mes-dossiers/{id}/word-pdf/{filename}', [Controller::class, 'pdfWordById'])->name('mes.dossiers.word.pdf');
    Route::get('/mes-dossiers/{id}/proprietes', [Controller::class, 'showProprietes'])->name('mes.dossiers.proprietes');
});

// Dossiers admin
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/dossiers', [AdminController::class, 'dossiers'])->name('admin.dossiers');
    Route::get('/dossiers/{id}/edit', [AdminController::class, 'editDemande'])->name('admin.dossiers.edit');
    Route::post('/dossiers/{id}/update', [AdminController::class, 'updateDemande'])->name('admin.dossiers.update');
    Route::delete('/dossiers/{id}/delete', [AdminController::class, 'deleteDemande'])->name('admin.dossiers.delete');
    Route::get('/dossiers/{id}/show', [AdminController::class, 'showDemande'])->name('admin.dossiers.show');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('admin.users.show');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::post('/users/{id}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/dossiers/{id}/word/{filename}', [AdminController::class, 'generateWordById'])->name('admin.dossiers.word');
    Route::get('/dossiers/{id}/word-view/{filename}', [AdminController::class, 'viewWordById'])->name('admin.dossiers.word.view');
    Route::get('/dossiers/{id}/word-pdf/{filename}', [AdminController::class, 'pdfWordById'])->name('admin.dossiers.word.pdf');
    // Ajoute ici d'autres routes admin si besoin
});

Route::get('/profil', [App\Http\Controllers\ProfilController::class, 'show'])->name('profil');
Route::post('/profil/update', [App\Http\Controllers\ProfilController::class, 'update'])->name('profil.update');
Route::post('/profil/delete', [App\Http\Controllers\ProfilController::class, 'delete'])->name('profil.delete'); 
