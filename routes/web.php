<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FormularController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StaticPageController;

// -----------------------------------
// RUTE PUBLICE
// -----------------------------------

// Ruta principală (lista anunțuri)
Route::get('/', [AdController::class, 'index'])->name('ads.index');

// Rute pentru vizualizarea paginilor statice
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');

// Ruta pentru Termeni și Condiții
Route::get('/termeni-si-conditii', [StaticPageController::class, 'termsAndConditions'])->name('terms');

// Rute pentru formulare și contact
Route::get('/formular', [FormularController::class, 'showForm'])->name('formular.show');
Route::post('/formular-submit', [FormularController::class, 'submitForm'])->name('formular.submit');
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');

// Vizualizare anunț individual
Route::get('/ads/{ad}', [AdController::class, 'show'])
    ->where('ad', '[0-9]+') // Constrângere pentru a accepta doar ID-uri numerice
    ->name('ads.show');

// Include rutele de autentificare generate de Breeze
require __DIR__ . '/auth.php';

// -----------------------------------
// RUTE PROTEJATE (AUTENTIFICARE NECESARĂ)
// -----------------------------------
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard utilizator
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Rute pentru anunțuri (CRUD fără index și show)
    Route::resource('ads', AdController::class)->except(['index', 'show']);

    // Rute pentru favorite
    Route::post('/ads/{ad}/favorite', [AdController::class, 'toggleFavorite'])->name('ads.toggleFavorite');
    Route::get('/favorites', [AdController::class, 'favorites'])->name('ads.favorites');

    // Profil utilizator
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Actualizare imagine de profil
    Route::post('/dashboard/profile-image', [UserDashboardController::class, 'updateProfileImage'])->name('dashboard.profile_image');

    // Adăugare anunț direct din dashboard
    Route::post('/dashboard/ads', [UserDashboardController::class, 'storeAd'])->name('dashboard.store_ad');
});

// Profilul unui alt utilizator
Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');

// -----------------------------------
// RUTE PENTRU PLĂȚI (STRIPE)
// -----------------------------------
Route::get('/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
Route::get('/payment-success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment-cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/stripe/webhook', [PaymentController::class, 'webhook'])->name('stripe.webhook');
