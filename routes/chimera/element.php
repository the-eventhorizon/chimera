<?php

use App\Http\Controllers\ElementController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/pages/{page}/elements/create', [ElementController::class, 'create'])->name('elements.create');
    Route::post('/pages/{page}/elements', [ElementController::class, 'store'])->name('elements.store');
    Route::get('/pages/{page}/{element}/edit', [ElementController::class, 'edit'])->name('elements.edit');
    Route::put('/pages/{page}/{element}', [ElementController::class, 'update'])->name('elements.update');
    Route::delete('/pages/{page}/{element}', [ElementController::class, 'destroy'])->name('elements.destroy');
});
