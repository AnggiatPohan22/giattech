<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ServiceController;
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

// ========== HOME & LANDING PAGE ==========
Route::get('/', [HomeController::class, 'index'])->name('home');

// ========== PAGES (Static Pages) ==========
Route::prefix('pages')->group(function () {
    Route::get('about', [PageController::class, 'about'])->name('pages.about');
    Route::get('contact', [PageController::class, 'contact'])->name('pages.contact');
    Route::get('services', [PageController::class, 'services'])->name('pages.services');
    Route::get('{slug}', [PageController::class, 'show'])->name('pages.show');
});

// ========== SERVICES ==========
Route::prefix('services')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('services.index');
    Route::get('type/{type}', [ServiceController::class, 'byType'])->name('services.byType');
    Route::get('{slug}', [ServiceController::class, 'show'])->name('services.show');
});

// ========== BLOG / POSTS ==========
Route::prefix('blog')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('posts.index');
    Route::get('search', [PostController::class, 'search'])->name('posts.search');
    Route::get('category/{slug}', [PostController::class, 'byCategory'])->name('posts.byCategory');
    Route::get('{slug}', [PostController::class, 'show'])->name('posts.show');
});

// ========== CONTACT ==========
Route::prefix('contact')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/', [ContactController::class, 'store'])->name('contact.store');
    Route::get('confirmation', [ContactController::class, 'confirmation'])->name('contact.confirmation');
});

// ========== REDIRECT OLD ROUTES (Optional) ==========
// Jika ada perubahan URL, bisa redirect ke yang baru
// Route::redirect('/old-url', '/new-url');
