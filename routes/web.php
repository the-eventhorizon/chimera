<?php

use App\Http\Controllers\ElementController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\FrontendController;
use App\Models\Page;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/new-element', function () {
    if (request()->ajax()) {
        $elementCount = request('elementCount');
        return view('components.new-element', compact('elementCount'));
    }
    abort(403);
});

// Auth routes

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('user.login');
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('user.register');
Route::delete('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
    Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
    Route::get('/pages/{page}', [PageController::class, 'show'])->name('pages.show');
    Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');

    Route::get('/pages/{page}/elements/create', [ElementController::class, 'create'])->name('elements.create');
    Route::post('/pages/{page}/elements', [ElementController::class, 'store'])->name('elements.store');
    Route::get('/pages/{page}/{element}/edit', [ElementController::class, 'edit'])->name('elements.edit');
    Route::put('/pages/{page}/{element}', [ElementController::class, 'update'])->name('elements.update');
    Route::delete('/page/{page}/{element}', [ElementController::class, 'destroy'])->name('elements.destroy');

    Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::get('/templates/create', [TemplateController::class, 'create'])->name('templates.create');
    Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');
    Route::get('/templates/{template}', [TemplateController::class, 'show'])->name('templates.show');
    Route::get('/templates/{template}/edit', [TemplateController::class, 'edit'])->name('templates.edit');
    Route::put('/templates/{template}', [TemplateController::class, 'update'])->name('templates.update');
    Route::delete('/templates/{template}', [TemplateController::class, 'destroy'])->name('templates.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/media', [HomeController::class, 'media'])->name('media');
    Route::get('/logs', [HomeController::class, 'logs'])->name('logs');
    Route::get('/activity', [HomeController::class, 'activity'])->name('activity');
    Route::get('/reports', [HomeController::class, 'reports'])->name('reports');
    Route::get('/help', [HomeController::class, 'help'])->name('help');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

});

foreach (Page::where('protected', 0)->get() as $page) {
    $uri = $page->getAllParents()->reverse()->pluck('slug')->implode('/') . '/' . $page->slug;
    Route::get($uri, [FrontendController::class, 'show'])->name('frontend.' . $page->slug);
}

foreach (Page::where('protected', 1)->get() as $page) {
    $uri = $page->getAllParents()->reverse()->pluck('slug')->implode('/') . '/' . $page->slug;
    Route::get($uri, [FrontendController::class, 'show'])->name('frontend.' . $page->slug)->middleware('auth');
}
