<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VillageProfileController;
use App\Http\Controllers\VillageStatisticController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\VillagePotentialController;
use App\Http\Controllers\LetterRequestController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Village Profile Routes
Route::prefix('profil-desa')->name('village-profile.')->group(function () {
    Route::get('/', [VillageProfileController::class, 'index'])->name('index');
    Route::get('/sejarah', [VillageProfileController::class, 'history'])->name('history');
    Route::get('/visi-misi', [VillageProfileController::class, 'visionMission'])->name('vision-mission');
    Route::get('/struktur-organisasi', [VillageProfileController::class, 'organization'])->name('organization');
});

// Village Statistics
Route::get('/statistik-desa', [VillageStatisticController::class, 'index'])->name('village-statistics.index');

// News Routes
Route::prefix('berita')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{slug}', [NewsController::class, 'show'])->name('show');
});

// Gallery Routes
Route::prefix('galeri')->name('gallery.')->group(function () {
    Route::get('/', [GalleryController::class, 'index'])->name('index');
    Route::get('/{id}', [GalleryController::class, 'show'])->name('show');
});

// Village Potentials Routes
Route::prefix('potensi-desa')->name('village-potentials.')->group(function () {
    Route::get('/', [VillagePotentialController::class, 'index'])->name('index');
    Route::get('/{slug}', [VillagePotentialController::class, 'show'])->name('show');
});

// Letter Request Routes
Route::prefix('layanan-surat')->name('letter-requests.')->group(function () {
    Route::get('/', [LetterRequestController::class, 'index'])->name('index');
    Route::get('/ajukan', [LetterRequestController::class, 'create'])->name('create');
    Route::post('/ajukan', [LetterRequestController::class, 'store'])->name('store');
    Route::get('/lacak', [LetterRequestController::class, 'track'])->name('track');
    Route::post('/lacak', [LetterRequestController::class, 'checkStatus'])->name('check-status');
    Route::get('/{requestNumber}', [LetterRequestController::class, 'show'])->name('show');
});

// Agenda Routes
Route::prefix('agenda')->name('agendas.')->group(function () {
    Route::get('/', [AgendaController::class, 'index'])->name('index');
    Route::get('/{id}', [AgendaController::class, 'show'])->name('show');
});

// Contact Routes
Route::prefix('kontak')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

// Auth Routes
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Di routes/web.php
Route::get('storage/{path}', function ($path) {
    $file = storage_path('app/public/' . $path);

    if (!File::exists($file)) {
        abort(404);
    }

    return response()->file($file);
})->where('path', '.*');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
