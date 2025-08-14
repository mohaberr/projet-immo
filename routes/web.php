<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EstimationController;
use App\Http\Controllers\CourtierController;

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
    Route::get('/courtier/dashboard', [CourtierController::class, 'dashboard'])->name('courtier.dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
});

// Routes spécifiques aux courtiers
Route::middleware('auth')->group(function () {
    // Dashboard et profil
    Route::get('/courtier/profile', [CourtierController::class, 'profile'])->name('courtier.profile');
    Route::put('/courtier/profile', [CourtierController::class, 'updateProfile'])->name('courtier.profile.update');
    Route::put('/courtier/profile/password', [CourtierController::class, 'updatePassword'])->name('courtier.profile.update-password');
    Route::get('/courtier/reports', [CourtierController::class, 'reports'])->name('courtier.reports');
    
    // Gestion des propriétés
    Route::get('/courtier/properties', [CourtierController::class, 'properties'])->name('courtier.properties.index');
    Route::get('/courtier/properties/create', [CourtierController::class, 'createProperty'])->name('courtier.properties.create');
    Route::post('/courtier/properties', [CourtierController::class, 'storeProperty'])->name('courtier.properties.store');
    Route::get('/courtier/properties/{property}', [CourtierController::class, 'showProperty'])->name('courtier.properties.show');
    Route::get('/courtier/properties/{property}/edit', [CourtierController::class, 'editProperty'])->name('courtier.properties.edit');
    Route::put('/courtier/properties/{property}', [CourtierController::class, 'updateProperty'])->name('courtier.properties.update');
    Route::patch('/courtier/properties/{property}/status', [CourtierController::class, 'updatePropertyStatus'])->name('courtier.properties.update-status');
    Route::delete('/courtier/properties/{property}', [CourtierController::class, 'destroyProperty'])->name('courtier.properties.destroy');
    Route::delete('/courtier/properties/{property}/images/{image}', [CourtierController::class, 'deletePropertyImage'])->name('courtier.properties.images.delete');
});

// Routes spécifiques aux clients
Route::middleware('auth')->group(function () {
    Route::get('/client/favorites', [ClientController::class, 'favorites'])->name('client.favorites');
    Route::get('/client/search', [ClientController::class, 'search'])->name('client.search');
    Route::get('/client/history', [ClientController::class, 'viewHistory'])->name('client.history');
    Route::get('/client/contacts', [ClientController::class, 'contactRequests'])->name('client.contacts');
    Route::post('/client/contact-broker/{property}', [ClientController::class, 'contactBroker'])->name('client.contact.broker');
    Route::post('/client/favorites/{property}/add', [ClientController::class, 'addToFavorites'])->name('client.favorites.add');
    Route::delete('/client/favorites/{property}/remove', [ClientController::class, 'removeFromFavorites'])->name('client.favorites.remove');
    
    // Routes pour le profil client
    Route::get('/client/profile', [ClientController::class, 'profile'])->name('client.profile');
    Route::get('/client/profile/edit', [ClientController::class, 'editProfile'])->name('client.profile.edit');
    Route::put('/client/profile', [ClientController::class, 'updateProfile'])->name('client.profile.update');
    Route::get('/client/profile/change-password', [ClientController::class, 'changePassword'])->name('client.profile.change-password');
    Route::put('/client/profile/change-password', [ClientController::class, 'updatePassword'])->name('client.profile.update-password');
    Route::delete('/client/profile/delete-account', [ClientController::class, 'deleteAccount'])->name('client.profile.delete-account');
    
    // Routes pour les estimations
    Route::get('/client/estimation', [EstimationController::class, 'index'])->name('client.estimation.index');
    Route::get('/client/estimation/create', [EstimationController::class, 'create'])->name('client.estimation.create');
    Route::post('/client/estimation', [EstimationController::class, 'store'])->name('client.estimation.store');
    Route::get('/client/estimation/success', [EstimationController::class, 'success'])->name('client.estimation.success');
    Route::get('/client/estimation/{id}', [EstimationController::class, 'show'])->name('client.estimation.show');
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
