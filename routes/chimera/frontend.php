<?php

use App\Http\Controllers\FrontendController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

if (!Schema::hasTable('pages')) {
    return;
}

foreach (Page::where('protected', 0)->get() as $page) {
    $uri = $page->getAllParents()->reverse()->pluck('slug')->implode('/') . '/' . $page->slug;
    Route::get($uri, [FrontendController::class, 'show'])->name('frontend.' . $page->slug);
}

foreach (Page::where('protected', 1)->get() as $page) {
    $uri = $page->getAllParents()->reverse()->pluck('slug')->implode('/') . '/' . $page->slug;
    Route::get($uri, [FrontendController::class, 'show'])->name('frontend.' . $page->slug)->middleware('auth');
}
