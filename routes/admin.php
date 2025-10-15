<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\GeoController;
use App\Http\Controllers\EnqueteurController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CandidatureExportController;
use App\Http\Controllers\CandidaturePdfController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CandidatureMailController;

Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
});



Route::middleware('auth:admin')->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('backOffice.pages.dashboard');
    // })->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/enqueteurs', function () {
        return view('backOffice.pages.enqueteurs');
    })->name('enqueteurs');

    Route::get('/historiques', function () {
        return view('backOffice.pages.historiques');
    })->name('historiques');

    Route::get('/analytiques', function () {
        return view('backOffice.pages.analytiques');
    })->name('analytiques');


    Route::get('/offers', function () {
        return view('backOffice.pages.offer');
    })->name('offers');

    // Route::get('/administrateurs', function () {
    //     return view('backOffice.pages.administrateurs');
    // })->name('administrateurs');

    Route::get('/offers/create', function () {
        return view('backOffice.pages.offer-create');
    })->name('offers.create');

    // Route::get('/profile', function () {
    //     return view('backOffice.pages.profile');
    // })->name('profile');

    Route::get('/regions', [GeoController::class, 'regions'])->name('regions');
    Route::get('/regions/{region}/districts', [GeoController::class, 'districts'])->name('districts');
    Route::get('/districts/{district}/communes', [GeoController::class, 'communes'])->name('communes');

    // Offers
    Route::get('/offers/{offre}/candidatures', [OffreController::class, 'showCandidatures'])->name('offers.candidatures');
    Route::get('/offers/{offer}/edit', [OffreController::class, 'edit'])->name('offers.edit');
    Route::get('/offersView/{offre}', [OffreController::class, 'viewOffer'])->name('offers.viewOffer');
    Route::put('/offers/{offer}', [OffreController::class, 'update'])->name('offers.update');
    Route::delete('/offers/{offre}', [OffreController::class, 'destroy'])->name('offers.destroy');
    Route::get('/getAllOffers', [OffreController::class, 'getAllOffers'])->name('getAllOffers');
    Route::post('/creat-offers', [OffreController::class, 'store'])->name('offers.store');
    Route::get('/offers/{offre}', [OffreController::class, 'getOffer'])->name('offers.show');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');


    // Enqueteurs
    Route::get('/enqueteurs/view', [EnqueteurController::class, 'index'])->name('enqueteurs.index');

    // Analytiques
    Route::get('/analytics/{timeRange}', [AnalyticsController::class, 'getAnalytics']);


    // Mise ajours de l'offre et finalisation Laza
    Route::get('/candidatures/{candidature}/responses', [OffreController::class, 'showCandidateResponses'])
        ->name('candidatures.responses');
    Route::put('/postule-offre/{candidature}', [OffreController::class, 'updateCandidatureStatus'])
        ->name('admin.candidatures.update-status');


    Route::post('offers/{offre}/export-excel', [CandidatureExportController::class, 'exportExcel'])
        ->name('offers.export-excel');

    // Route pour la recherche de candidatures (optionnelle)
    Route::get('offers/{offre}/search-candidatures', [CandidatureExportController::class, 'searchCandidatures'])
        ->name('offers.search-candidatures');

    Route::get('/candidatures/{candidature}/pdf', [CandidaturePdfController::class, 'downloadResponses'])
        ->name('candidatures.pdf');

    //Profile
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');


    // Gestion Admin
    Route::get('/administrateurs', [AdminController::class, 'index'])->name('administrateurs.index');
    Route::post('/administrateurs', [AdminController::class, 'store'])->name('administrateurs.store');
    Route::post('/admin/update-status/{id}', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');

    // EmailCandidature
    Route::put('/admin/validate_status/{id}', [CandidatureMailController::class, 'updateCandidatureStatus'])
        ->name('admin.candidatures.update');
    Route::put('/admin/Rejete_status/{id}', [CandidatureMailController::class, 'updateCandidatureStatus'])
        ->name('admin.candidatures.update');
});
