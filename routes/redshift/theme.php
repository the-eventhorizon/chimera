<?php

use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('themes', [ThemeController::class, 'index'])->name('themes.index');
    Route::get('themes/create', [ThemeController::class, 'create'])->name('themes.create');
    Route::get('themes/{theme}', [ThemeController::class, 'show'])->name('themes.show');
    Route::post('themes', [ThemeController::class, 'store'])->name('themes.store');
    Route::get('themes/{theme}/edit', [ThemeController::class, 'edit'])->name('themes.edit');
    Route::patch('themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');
    Route::delete('themes/{theme}', [ThemeController::class, 'destroy'])->name('themes.destroy');
    Route::patch('themes/{theme}/activate', [ThemeController::class, 'activate'])->name('themes.activate');
});
