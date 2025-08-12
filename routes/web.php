<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanguageController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes de changement de langue
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// Page de test de traduction (à supprimer en production)
Route::get('/translation-test', function () {
    return view('translation-test');
})->name('translation.test');

// Routes d'authentification
Route::get('/login/{role?}', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register/{role?}', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pages de connexion spécifiques par rôle
Route::get('/login-client', function() {
    return redirect()->route('login', 'client');
})->name('login.client');

Route::get('/login-courtier', function() {
    return redirect()->route('login', 'courtier');
})->name('login.courtier');

Route::get('/login-admin', function() {
    return redirect()->route('login', 'admin');
})->name('login.admin');

// Routes des propriétés (publiques)
Route::resource('properties', PropertyController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);

// Routes protégées pour les propriétés
Route::middleware('auth')->group(function () {
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
    Route::delete('/properties/{property}/images/{image}', [PropertyController::class, 'deleteImage'])->name('properties.images.delete');
});

// Tableaux de bord
Route::middleware('auth')->group(function () {
    Route::get('/client/dashboard', [DashboardController::class, 'clientDashboard'])->name('client.dashboard');
    Route::get('/courtier/dashboard', [DashboardController::class, 'courtierDashboard'])->name('courtier.dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
});

// Redirection après connexion
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login');
    }
    
    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'courtier':
            return redirect()->route('courtier.dashboard');
        case 'client':
            return redirect()->route('client.dashboard');
        default:
            return redirect()->route('home');
    }
})->middleware('auth')->name('dashboard');
