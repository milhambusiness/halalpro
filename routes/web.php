<?php

declare(strict_types=1);

use App\Http\Controllers\AdminActivityController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\WhatsAppRedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/kebijakan-privasi', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terima-kasih', [HomeController::class, 'thankYou'])->name('thank-you');

Route::post('/lead', [LeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('lead.store');

Route::get('/wa/{source}', WhatsAppRedirectController::class)
    ->where('source', '[a-z0-9\-]+')
    ->middleware('throttle:30,1')
    ->name('wa.redirect');

Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [HomeController::class, 'robots'])->name('robots');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('authenticate');

    Route::middleware('admin.auth')->group(function (): void {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/leads/export', [AdminController::class, 'exportCsv'])->name('leads.export');
        Route::post('/activities', [AdminActivityController::class, 'store'])->name('activities.store');
        Route::delete('/activities/{activity}', [AdminActivityController::class, 'destroy'])->name('activities.destroy');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    });
});
