<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\LinkClickController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileDetailsController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\AppearanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Bisa dibuka tanpa login
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/u/{username}', PublicProfileController::class)->name('public-profile');
    Route::get('/go/{link}', LinkClickController::class)->whereNumber('link')->name('link.go');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Pengaturan akun
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profil publik
    Route::get('/dashboard/profil', [ProfileDetailsController::class, 'edit'])->name('profile-details.edit');
    Route::put('/dashboard/profil', [ProfileDetailsController::class, 'update'])->name('profile-details.update');

    //Tampilan
    Route::get('/dashboard/tampilan', [AppearanceController::class, 'edit'])->name('appearance.edit');
    Route::put('/dashboard/tampilan', [AppearanceController::class, 'update'])->name('appearance.update');

    // Tautan
    Route::get('/dashboard/tautan', [LinkController::class, 'index'])->name('links.index');
    Route::post('/dashboard/tautan', [LinkController::class, 'store'])->name('links.store');
    Route::put('/dashboard/tautan/{link}', [LinkController::class, 'update'])->name('links.update');
    Route::delete('/dashboard/tautan/{link}', [LinkController::class, 'destroy'])->name('links.destroy');
    Route::patch('/dashboard/tautan/{link}/status', [LinkController::class, 'toggle'])->name('links.toggle');
    Route::patch('/dashboard/tautan/{link}/urutan', [LinkController::class, 'move'])->name('links.move');

    // Statistik
    Route::get('/dashboard/analitik', AnalyticsController::class)->name('analytics');
});

require __DIR__.'/auth.php';