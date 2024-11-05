<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/new-element', [HomeController::class, 'newElement']);
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/media', [HomeController::class, 'media'])->name('media');
    Route::get('/logs', [HomeController::class, 'logs'])->name('logs');
    Route::get('/activity', [HomeController::class, 'activity'])->name('activity');
    Route::get('/reports', [HomeController::class, 'reports'])->name('reports');
    Route::get('/help', [HomeController::class, 'help'])->name('help');
});
