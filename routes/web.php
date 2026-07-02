<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OpinionController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==============================
// Halaman Publik (Portofolio)
// ==============================
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/project/{slug}', [PortfolioController::class, 'showProject'])->name('project.show');
Route::post('/contact', [PortfolioController::class, 'sendMessage'])->name('contact.send');

// ==============================
// Autentikasi bawaan Laravel (Breeze/Jetstream/Fortify)
// Jika belum pakai starter kit, install Breeze:
// composer require laravel/breeze --dev && php artisan breeze:install blade
// File auth.php baru akan tersedia setelah Breeze ter-install.
// ==============================
if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}

// ==============================
// Halaman Admin (harus login)
// ==============================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('projects', AdminProjectController::class)->except(['show']);
    Route::resource('activities', ActivityController::class)->except(['show']);
    Route::resource('opinions', OpinionController::class)->except(['show']);
    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
});
