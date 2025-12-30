<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\Admin\VillageStatisticController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NewsCategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PotentialCategoryController;
use App\Http\Controllers\Admin\VillagePotentialController;
use App\Http\Controllers\Admin\LetterRequestController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Village Profile (singleton)
    Route::get('village-profile', [VillageProfileController::class, 'index'])->name('village-profile.index');
    Route::get('village-profile/create', [VillageProfileController::class, 'create'])->name('village-profile.create');
    Route::post('village-profile', [VillageProfileController::class, 'store'])->name('village-profile.store');
    Route::get('village-profile/edit', [VillageProfileController::class, 'edit'])->name('village-profile.edit');
    Route::put('village-profile', [VillageProfileController::class, 'update'])->name('village-profile.update');
    Route::delete('village-profile', [VillageProfileController::class, 'destroy'])->name('village-profile.destroy');

    // Village Statistics
    Route::resource('village-statistics', VillageStatisticController::class);

    // News Categories
    Route::resource('news-categories', NewsCategoryController::class);

    // News
    Route::resource('news', NewsController::class);

    // Galleries
    Route::resource('galleries', GalleryController::class);

    // Potential Categories
    Route::resource('potential-categories', PotentialCategoryController::class);

    // Village Potentials
    Route::resource('village-potentials', VillagePotentialController::class);

    // Letter Requests
    Route::resource('letter-requests', LetterRequestController::class)->except(['create', 'store', 'edit']);
    Route::put('letter-requests/{letterRequest}/status', [LetterRequestController::class, 'updateStatus'])->name('letter-requests.update-status');
    Route::get('letter-requests/{letterRequest}/download-pdf', [LetterRequestController::class, 'generatePdf'])->name('letter-requests.download-pdf');
    Route::get('letter-requests/{letterRequest}/preview-pdf', [LetterRequestController::class, 'previewPdf'])->name('letter-requests.preview-pdf');

    // Agendas
    Route::resource('agendas', AgendaController::class);

    // Contacts
    Route::resource('contacts', ContactController::class)->only(['index', 'destroy']);
    Route::patch('contacts/{contact}/reply', [ContactController::class, 'reply'])->name('contacts.reply');

    // Users
    Route::resource('users', UserController::class)->except(['show']);

    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
});
