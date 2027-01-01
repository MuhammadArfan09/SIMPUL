<?php

use App\Http\Controllers\LinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileDetailsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/u/{username}', PublicProfileController::class)->name('public-profile');

Route::middleware('auth')->group(function () {
    // Pengaturan akun (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profil publik
    Route::get('/dashboard/profil', [ProfileDetailsController::class, 'edit'])->name('profile-details.edit');
    Route::put('/dashboard/profil', [ProfileDetailsController::class, 'update'])->name('profile-details.update');

    // Tautan
    Route::get('/dashboard/tautan', [LinkController::class, 'index'])->name('links.index');
    Route::post('/dashboard/tautan', [LinkController::class, 'store'])->name('links.store');
    Route::delete('/dashboard/tautan/{link}', [LinkController::class, 'destroy'])->name('links.destroy');
    Route::put('/dashboard/tautan/{link}', [LinkController::class, 'update'])->name('links.update');
    Route::patch('/dashboard/tautan/{link}/status', [LinkController::class, 'toggle'])->name('links.toggle');
    Route::patch('/dashboard/tautan/{link}/urutan', [LinkController::class, 'move'])->name('links.move');
});


require __DIR__.'/auth.php';